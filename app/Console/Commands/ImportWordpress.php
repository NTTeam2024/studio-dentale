<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Models\Post;
use App\Models\PostDetail;
use App\Models\Template;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

/**
 * Imports categories, pages, and posts (blogs) from the live studiodentale.org
 * WordPress REST API into this app's own `categories`/`posts`/`post_details`
 * tables — a one-time (but safely re-runnable) migration path off WordPress.
 *
 * Unlike the source app's migrate_wp_blogs.py (which shells out to a `mariadb`
 * CLI with hand-escaped SQL), this uses Eloquent's updateOrCreate() throughout
 * so re-running the command is safe and converges rather than duplicating rows.
 *
 * Usage:
 *   php artisan import:wordpress            # fetch + write
 *   php artisan import:wordpress --dry-run  # fetch + report counts only
 */
class ImportWordpress extends Command
{
    protected $signature = 'import:wordpress {--dry-run : Fetch and report what would happen without writing anything}';

    protected $description = 'Import categories, pages, and posts from the studiodentale.org WordPress REST API';

    private const BASE_URL = 'https://studiodentale.org/wp-json/wp/v2/';

    /**
     * WP page slug => local Blade template_url, per SPEC.md's "Frontend page
     * → template mapping" table. Any page slug not listed here falls back to
     * the generic 'page' template.
     */
    private const TEMPLATE_MAP = [
        'about-us' => 'about',
        'our-team' => 'team',
        'what-patients-say' => 'testimonials',
        'gallery' => 'gallery',
        'smile-gallery' => 'smile-gallery',
        'cosmetic-dentistry' => 'treatment-category',
        'teeth-whitening' => 'treatment-detail',
        'dr-nikita-agarwal' => 'doctor-profile',
    ];

    /** WP page id/slug for the site's built-in "home" page — superseded by our own hand-built index.html -> home template, never imported. */
    private const WP_HOME_PAGE_ID = 165;

    public function handle(): int
    {
        $dryRun = (bool) $this->option('dry-run');

        if ($dryRun) {
            $this->warn('Running in --dry-run mode — nothing will be written to the database or disk.');
        }

        $this->info('Starting WordPress import from ' . self::BASE_URL);
        $this->newLine();

        [$categoryCount, $skippedCategoryCount, $wpIdToLocalCategoryId] = $this->importCategories($dryRun);
        $this->newLine();

        $pagesImported = $this->importPages($dryRun);
        $this->newLine();

        $postsImported = $this->importPosts($wpIdToLocalCategoryId, $dryRun);
        $this->newLine();

        $this->info('Import summary:');
        $this->line("  Categories: {$categoryCount} imported/updated, {$skippedCategoryCount} skipped (count = 0)");
        $this->line("  Pages: {$pagesImported} imported/updated");
        $this->line("  Posts (blogs): {$postsImported} imported/updated");

        $this->newLine();
        $this->info($dryRun ? 'Dry run complete — no data was written.' : 'Import complete.');

        return self::SUCCESS;
    }

    /**
     * Step 1: categories. Skips WP categories with count = 0 (this install has
     * several leftover demo/theme categories — "Ambulance", "Brain",
     * "Cardinal", "Illness", "Pain", "Weight" — with zero posts, detected
     * generically here by count rather than hardcoding those names).
     *
     * @return array{0:int,1:int,2:array<int,int>} [imported count, skipped count, wpCategoryId => localCategoryId]
     */
    private function importCategories(bool $dryRun): array
    {
        $this->info('Fetching categories...');
        $wpCategories = $this->fetchAllPages('categories', ['per_page' => 100]);
        $this->line('  Found ' . count($wpCategories) . ' categories on WordPress.');

        $wpIdToLocalId = [];
        $wpIdToParentWpId = [];
        $imported = 0;
        $skipped = 0;

        foreach ($wpCategories as $wpCategory) {
            if ((int) ($wpCategory['count'] ?? 0) === 0) {
                $skipped++;
                continue;
            }

            $slug = $wpCategory['slug'];
            $title = $this->decode($wpCategory['name'] ?? $slug);
            $description = $this->decode($wpCategory['description'] ?? '') ?: null;

            if ($dryRun) {
                $this->line("  [dry-run] would upsert category: {$title} ({$slug})");
                $imported++;
                continue;
            }

            $category = Category::updateOrCreate(
                ['category_url' => $slug],
                [
                    'category_title' => $title,
                    'category_content' => $description,
                    'status' => 1,
                ]
            );

            $wpIdToLocalId[$wpCategory['id']] = $category->id;
            $wpIdToParentWpId[$wpCategory['id']] = (int) ($wpCategory['parent'] ?? 0);
            $imported++;
        }

        // Second pass: wire up parent_category (stored as a string per the
        // existing schema convention, not an FK) now that every category that
        // will exist has a local id. Categories whose WP parent had count = 0
        // (and was therefore skipped above) are simply left without a parent.
        if (!$dryRun) {
            foreach ($wpIdToParentWpId as $wpId => $parentWpId) {
                if ($parentWpId && isset($wpIdToLocalId[$parentWpId]) && isset($wpIdToLocalId[$wpId])) {
                    Category::where('id', $wpIdToLocalId[$wpId])->update([
                        'parent_category' => (string) $wpIdToLocalId[$parentWpId],
                    ]);
                }
            }
        }

        $this->info("Categories: {$imported} imported/updated, {$skipped} skipped.");

        return [$imported, $skipped, $wpIdToLocalId];
    }

    /**
     * Step 2: pages -> posts (post_type = 'page').
     */
    private function importPages(bool $dryRun): int
    {
        $this->info('Fetching pages...');
        $wpPages = $this->fetchAllPages('pages', ['per_page' => 100, '_embed' => 1]);
        $this->line('  Found ' . count($wpPages) . ' pages on WordPress.');

        $imported = 0;
        $failed = 0;

        foreach ($wpPages as $wpPage) {
            $slug = $wpPage['slug'] ?? '';

            if ((int) ($wpPage['id'] ?? 0) === self::WP_HOME_PAGE_ID || $slug === 'home') {
                $this->line("  Skipping WP 'home' page (id " . ($wpPage['id'] ?? '?') . ") — superseded by the static site's own home template.");
                continue;
            }

            $title = $this->decode(strip_tags($wpPage['title']['rendered'] ?? $slug));
            $templateUrl = self::TEMPLATE_MAP[$slug] ?? 'page';

            if ($dryRun) {
                $this->line("  [dry-run] would upsert page: {$title} ({$slug}) -> template '{$templateUrl}'");
                $imported++;
                continue;
            }

            // Each page is independent — one bad row (a network blip on its
            // image, an unexpected DB error) must not abort the other ~68.
            try {
                $templateId = $this->resolveTemplateId($templateUrl);

                $contentHtml = $wpPage['content']['rendered'] ?? '';
                $featuredUrl = $this->resolveFeaturedImageUrl($wpPage);
                $featuredLocalPath = $this->downloadImage($featuredUrl, 'page');
                $rewrittenContent = $this->rewriteInlineImages($contentHtml, 'page');
                [$metaTitle, $metaDescription] = $this->extractSeoMeta($wpPage);

                $post = Post::updateOrCreate(
                    ['post_url' => $slug, 'post_type' => 'page'],
                    [
                        'post_title' => Str::limit($title, 250, ''),
                        'template' => $templateId,
                        'feature_image' => $featuredLocalPath,
                        'published_at' => $this->parseWpDate($wpPage['date'] ?? null),
                        'status' => 1,
                    ]
                );

                PostDetail::updateOrCreate(
                    ['post_id' => $post->id],
                    [
                        'post_content' => $rewrittenContent,
                        'meta_title' => $metaTitle,
                        'meta_description' => $metaDescription,
                    ]
                );

                $this->line("  Imported page: {$title} ({$slug})");
                $imported++;
            } catch (\Throwable $e) {
                $failed++;
                $this->error("  Failed to import page '{$slug}': " . $e->getMessage());
            }
        }

        $this->info("Pages: {$imported} imported/updated" . ($failed ? ", {$failed} failed (see errors above)" : '') . '.');

        return $imported;
    }

    /**
     * Step 3: posts -> posts (post_type = 'blogs').
     *
     * @param array<int,int> $wpIdToLocalCategoryId
     */
    private function importPosts(array $wpIdToLocalCategoryId, bool $dryRun): int
    {
        $this->info('Fetching posts...');
        $wpPosts = $this->fetchAllPages('posts', ['per_page' => 100, '_embed' => 1]);
        $this->line('  Found ' . count($wpPosts) . ' posts on WordPress.');

        $imported = 0;
        $failed = 0;

        foreach ($wpPosts as $wpPost) {
            $slug = $wpPost['slug'] ?? '';
            $title = $this->decode(strip_tags($wpPost['title']['rendered'] ?? $slug));

            // This schema is single-category-per-post (no pivot table) — use
            // the first WP category id that has a matching local category row.
            $localCategoryId = null;
            foreach (($wpPost['categories'] ?? []) as $wpCategoryId) {
                if (isset($wpIdToLocalCategoryId[$wpCategoryId])) {
                    $localCategoryId = $wpIdToLocalCategoryId[$wpCategoryId];
                    break;
                }
            }

            if ($dryRun) {
                $this->line("  [dry-run] would upsert blog post: {$title} ({$slug})");
                $imported++;
                continue;
            }

            // Each post is independent — one bad row must not abort the
            // other ~109 (a real bug we hit: an unguarded HTTP call and an
            // over-length SEO field could each silently kill the whole run).
            try {
                $contentHtml = $wpPost['content']['rendered'] ?? '';
                $excerptText = trim(strip_tags($wpPost['excerpt']['rendered'] ?? ''));
                $overview = Str::limit($excerptText, 300, '...');

                $featuredUrl = $this->resolveFeaturedImageUrl($wpPost);
                $featuredLocalPath = $this->downloadImage($featuredUrl, 'blog');
                $rewrittenContent = $this->rewriteInlineImages($contentHtml, 'blog');
                [$metaTitle, $metaDescription] = $this->extractSeoMeta($wpPost);

                $post = Post::updateOrCreate(
                    ['post_url' => $slug, 'post_type' => 'blogs'],
                    [
                        'post_title' => Str::limit($title, 250, ''),
                        'overview' => $overview,
                        'category' => $localCategoryId,
                        'feature_image' => $featuredLocalPath,
                        'published_at' => $this->parseWpDate($wpPost['date'] ?? null),
                        'status' => 1,
                    ]
                );

                PostDetail::updateOrCreate(
                    ['post_id' => $post->id],
                    [
                        'post_content' => $rewrittenContent,
                        'meta_title' => $metaTitle,
                        'meta_description' => $metaDescription,
                    ]
                );

                $this->line("  Imported post: {$title} ({$slug})" . ($featuredLocalPath ? '' : ' [no image]'));
                $imported++;
            } catch (\Throwable $e) {
                $failed++;
                $this->error("  Failed to import post '{$slug}': " . $e->getMessage());
            }
        }

        $this->info("Posts: {$imported} imported/updated" . ($failed ? ", {$failed} failed (see errors above)" : '') . '.');

        return $imported;
    }

    /**
     * Fetches every page of a paginated WP REST endpoint, following the
     * X-WP-TotalPages response header rather than assuming per_page=100
     * always covers the whole collection in one request.
     *
     * @return array<int,array<string,mixed>>
     */
    private function fetchAllPages(string $endpoint, array $query = []): array
    {
        $all = [];
        $page = 1;
        $totalPages = 1;

        do {
            $response = Http::timeout(30)->retry(2, 500)->get(self::BASE_URL . $endpoint, array_merge($query, [
                'page' => $page,
            ]));

            if ($response->failed()) {
                $this->error("  Failed to fetch {$endpoint} page {$page}: HTTP " . $response->status());
                break;
            }

            $items = $response->json();
            if (!is_array($items) || $items === []) {
                break;
            }

            $all = array_merge($all, $items);

            $totalPages = (int) ($response->header('X-WP-TotalPages') ?: 1);
            $page++;
        } while ($page <= $totalPages);

        return $all;
    }

    /**
     * Resolves the WP featured image URL for a page/post fetched with
     * `_embed=1`, falling back to a direct /media/{id} call (matching the
     * source script's behavior) when the embedded object isn't present.
     */
    private function resolveFeaturedImageUrl(array $item): ?string
    {
        $embeddedMedia = $item['_embedded']['wp:featuredmedia'][0] ?? null;
        if (is_array($embeddedMedia) && !empty($embeddedMedia['source_url'])) {
            return $embeddedMedia['source_url'];
        }

        $mediaId = (int) ($item['featured_media'] ?? 0);
        if ($mediaId === 0) {
            return null;
        }

        try {
            $response = Http::timeout(30)->get(self::BASE_URL . 'media/' . $mediaId);
            if ($response->failed()) {
                return null;
            }

            return $response->json('source_url');
        } catch (\Throwable $e) {
            $this->warn("  Could not resolve media #{$mediaId}: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Downloads a remote image into public/uploads/{subdir}/ and returns the
     * app-relative path to store on the model (e.g. "/uploads/page/foo.jpg").
     * Idempotent: skips the download if the destination file already exists.
     */
    private function downloadImage(?string $url, string $subdir): ?string
    {
        if (empty($url)) {
            return null;
        }

        $path = parse_url($url, PHP_URL_PATH);
        $basename = $path ? basename($path) : null;
        if (!$basename) {
            return null;
        }

        // Prefix with a short hash of the full URL so two different source
        // paths that happen to share a basename never collide on disk.
        $filename = substr(md5($url), 0, 8) . '-' . $basename;

        $destDir = public_path('uploads/' . $subdir);
        if (!is_dir($destDir)) {
            mkdir($destDir, 0755, true);
        }

        $destPath = $destDir . '/' . $filename;

        if (!file_exists($destPath)) {
            try {
                $response = Http::timeout(30)->get($url);
                if ($response->failed()) {
                    $this->warn("  Could not download image ({$response->status()}): {$url}");
                    return null;
                }
                file_put_contents($destPath, $response->body());
            } catch (\Throwable $e) {
                $this->warn("  Error downloading image {$url}: " . $e->getMessage());
                return null;
            }
        }

        return '/uploads/' . $subdir . '/' . $filename;
    }

    /**
     * Rewrites every <img src="https://studiodentale.org/wp-content/uploads/...">
     * inside a chunk of WP-rendered content HTML: downloads the image locally
     * and rewrites the src to the new /uploads/{subdir}/... path. Leaves any
     * other <img> tags (already-local, or from a different host) untouched.
     */
    private function rewriteInlineImages(?string $html, string $subdir): string
    {
        if (empty($html)) {
            return '';
        }

        return preg_replace_callback(
            '/<img([^>]*?)\ssrc=["\']([^"\']+)["\']/i',
            function (array $matches) use ($subdir) {
                $src = $matches[2];

                if (!Str::contains($src, 'studiodentale.org/wp-content/uploads/')) {
                    return $matches[0];
                }

                $newSrc = $this->downloadImage($src, $subdir);
                if (!$newSrc) {
                    return $matches[0];
                }

                return '<img' . $matches[1] . ' src="' . $newSrc . '"';
            },
            $html
        ) ?? $html;
    }

    /**
     * Reads Yoast/RankMath SEO title+description off a WP item when present,
     * falling back to the post title / excerpt otherwise.
     *
     * @return array{0:?string,1:?string}
     */
    private function extractSeoMeta(array $item): array
    {
        $title = $item['yoast_head_json']['title']
            ?? $item['rank_math_title']
            ?? null;

        $description = $item['yoast_head_json']['description']
            ?? $item['rank_math_description']
            ?? null;

        if (empty($title)) {
            $title = $this->decode(strip_tags($item['title']['rendered'] ?? '')) ?: null;
        }

        if (empty($description)) {
            $excerpt = trim(strip_tags($item['excerpt']['rendered'] ?? ''));
            $description = $excerpt !== '' ? $excerpt : null;
        }

        // meta_title/meta_description are string(255) columns — yoast_head_json
        // values in particular are unbounded and WILL throw a data-truncation
        // QueryException under strict-mode MySQL if left as-is, aborting the
        // whole import mid-loop. Always cap defensively, well under 255.
        $title = $title ? Str::limit($this->decode(strip_tags($title)), 250, '...') : null;
        $description = $description ? Str::limit($this->decode(strip_tags($description)), 250, '...') : null;

        return [$title ?: null, $description ?: null];
    }

    /**
     * Ensures a Template row exists for the given template_url, creating it
     * with a sensible default name if PageTemplateSeeder hasn't run yet or
     * doesn't cover this slug — so the import never fails on a missing
     * Template row regardless of seeding order.
     */
    private function resolveTemplateId(string $templateUrl): int
    {
        return Template::firstOrCreate(
            ['template_url' => $templateUrl],
            [
                'template_name' => Str::title(str_replace('-', ' ', $templateUrl)) . ' Template',
                'status' => 1,
            ]
        )->id;
    }

    private function decode(?string $value): string
    {
        return html_entity_decode(trim((string) $value), ENT_QUOTES | ENT_HTML5);
    }

    /**
     * WP's REST API `date` field (e.g. "2025-03-14T09:30:00") is the post's
     * original publish date in site-local time — parse it into a real
     * Carbon instance for `published_at`, rather than letting every
     * imported post's date default to "today" (when the DB row was
     * written) via created_at.
     */
    private function parseWpDate(?string $wpDate): ?\Illuminate\Support\Carbon
    {
        if (empty($wpDate)) {
            return null;
        }

        try {
            return \Illuminate\Support\Carbon::parse($wpDate);
        } catch (\Throwable $e) {
            return null;
        }
    }
}
