<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $configUrl = config('app.url');
        $baseUrl = ($configUrl && !str_contains($configUrl, 'localhost'))
            ? rtrim($configUrl, '/')
            : 'https://studiodentale.org';

        // Helper function to build canonical trailing slash URL
        $formatUrl = function ($path = '') use ($baseUrl) {
            $path = trim($path, '/');
            return $path === '' ? $baseUrl . '/' : $baseUrl . '/' . $path . '/';
        };

        // 1. Core / Static Pages
        $staticUrls = [
            '' => ['priority' => '1.0', 'changefreq' => 'daily'],
            'about-us' => ['priority' => '0.9', 'changefreq' => 'weekly'],
            'our-team' => ['priority' => '0.9', 'changefreq' => 'weekly'],
            'dr-nikita-agarwal' => ['priority' => '0.9', 'changefreq' => 'weekly'],
            'what-patients-say' => ['priority' => '0.9', 'changefreq' => 'weekly'],
            'smile-gallery' => ['priority' => '0.9', 'changefreq' => 'weekly'],
            'gallery' => ['priority' => '0.9', 'changefreq' => 'weekly'],
            'blog' => ['priority' => '0.8', 'changefreq' => 'daily'],
            'technology-standards' => ['priority' => '0.8', 'changefreq' => 'monthly'],
            'emergency-care' => ['priority' => '0.8', 'changefreq' => 'monthly'],
        ];

        // 2. All Active Treatment & CMS Pages
        $pages = Post::where('post_type', 'page')
            ->where('status', 1)
            ->whereNotIn('post_url', array_keys($staticUrls))
            ->get(['post_url', 'updated_at', 'created_at']);

        // 3. All Active Blog Posts
        $blogs = Post::where('post_type', 'blogs')
            ->where('status', 1)
            ->get(['post_url', 'updated_at', 'created_at']);

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">' . "\n";

        // Add Core Static Pages
        foreach ($staticUrls as $path => $meta) {
            $loc = $formatUrl($path);
            $xml .= '  <url>' . "\n";
            $xml .= '    <loc>' . htmlspecialchars($loc) . '</loc>' . "\n";
            $xml .= '    <lastmod>' . date('Y-m-d') . '</lastmod>' . "\n";
            $xml .= '    <changefreq>' . $meta['changefreq'] . '</changefreq>' . "\n";
            $xml .= '    <priority>' . $meta['priority'] . '</priority>' . "\n";
            $xml .= '  </url>' . "\n";
        }

        // Add Active Pages (Treatment pages, etc)
        foreach ($pages as $page) {
            if (empty($page->post_url)) continue;
            $lastmod = ($page->updated_at ?: $page->created_at)->format('Y-m-d');
            $loc = $formatUrl($page->post_url);
            $xml .= '  <url>' . "\n";
            $xml .= '    <loc>' . htmlspecialchars($loc) . '</loc>' . "\n";
            $xml .= '    <lastmod>' . $lastmod . '</lastmod>' . "\n";
            $xml .= '    <changefreq>weekly</changefreq>' . "\n";
            $xml .= '    <priority>0.8</priority>' . "\n";
            $xml .= '  </url>' . "\n";
        }

        // Add Active Blog Posts (Root level blog URLs /{slug}/)
        foreach ($blogs as $blog) {
            if (empty($blog->post_url)) continue;
            $lastmod = ($blog->updated_at ?: $blog->created_at)->format('Y-m-d');
            $loc = $formatUrl($blog->post_url);
            $xml .= '  <url>' . "\n";
            $xml .= '    <loc>' . htmlspecialchars($loc) . '</loc>' . "\n";
            $xml .= '    <lastmod>' . $lastmod . '</lastmod>' . "\n";
            $xml .= '    <changefreq>monthly</changefreq>' . "\n";
            $xml .= '    <priority>0.7</priority>' . "\n";
            $xml .= '  </url>' . "\n";
        }

        $xml .= '</urlset>';

        return response($xml, 200, [
            'Content-Type' => 'text/xml; charset=utf-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }
}
