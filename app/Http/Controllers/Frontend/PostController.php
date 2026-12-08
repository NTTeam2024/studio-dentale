<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PostController extends Controller
{
    /**
     * GET / — resolves the single homepage Post row (post_url = '', post_type = 'page')
     * and renders frontend/home.blade.php directly (the homepage does not go through the
     * templates/template picker system — it always renders this one view).
     */
    public function home()
    {
        $post = Post::with('details')
            ->where('post_url', '')
            ->where('post_type', 'page')
            ->where('status', 1)
            ->first();

        return view('frontend.home', compact('post'));
    }

    /**
     * GET /blog — paginated blog listing. Always renders frontend/blog.blade.php,
     * regardless of any `template` value (blog listing/detail are special-cased,
     * not resolved via the templates table). Renders page 1 / "All" category
     * server-side; switching category or page after that happens via
     * blogData() over fetch() so the URL bar always stays "/blog".
     */
    public function blogIndex(Request $request)
    {
        $posts = $this->blogQuery($request)->paginate(9);
        $categories = $this->blogCategories();
        $activeCategory = $request->input('category', 'all');

        return view('frontend.blog', compact('posts', 'categories', 'activeCategory'));
    }

    /**
     * GET /blog/data — same listing, filtered/paginated, but returns just the
     * grid+pagination partial's HTML for the "/blog" page's fetch()-driven
     * category filter and pagination (see public/js/main.js initBlogListing()).
     * Never touches the browser's URL bar.
     */
    public function blogData(Request $request)
    {
        $posts = $this->blogQuery($request)->paginate(9);

        return view('frontend.partials.blog-grid', compact('posts'))->render();
    }

    /**
     * Shared query for blogIndex()/blogData() — post_type=blogs, optionally
     * filtered by category slug and/or a search term.
     */
    private function blogQuery(Request $request)
    {
        $query = Post::with('categoryRelation')
            ->where('post_type', 'blogs')
            ->where('status', 1);

        if ($request->filled('category') && $request->input('category') !== 'all') {
            $query->whereHas('categoryRelation', function ($q) use ($request) {
                $q->where('category_url', $request->input('category'));
            });
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('post_title', 'like', "%{$search}%")
                    ->orWhere('post_heading', 'like', "%{$search}%")
                    ->orWhere('post_subheading', 'like', "%{$search}%")
                    ->orWhere('overview', 'like', "%{$search}%");
            });
        }

        return $query->orderBy('created_at', 'desc')->orderBy('id', 'desc');
    }

    /**
     * Categories that actually have at least one live blog post, for the
     * "/blog" listing page's filter bar.
     */
    private function blogCategories()
    {
        return Category::where('status', 1)
            ->whereHas('posts', fn ($q) => $q->where('post_type', 'blogs')->where('status', 1))
            ->orderBy('category_title')
            ->get();
    }

    /**
     * GET /{slug} (via the catch-all) — single blog post. Always renders
     * frontend/blog-details.blade.php.
     */
    public function blogShow($slug)
    {
        $post = Post::with(['details', 'categoryRelation'])
            ->where('post_url', $slug)
            ->where('post_type', 'blogs')
            ->where('status', 1)
            ->first();

        if (!$post) {
            abort(404);
        }

        $related = Post::with('categoryRelation')
            ->where('post_type', 'blogs')
            ->where('status', 1)
            ->where('id', '!=', $post->id)
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->limit(3)
            ->get();

        return view('frontend.blog-details', compact('post', 'related'));
    }

    /**
     * GET /category/{slug} — posts in a category, paginated.
     */
    public function categoryShow(Request $request, $slug)
    {
        $category = Category::where('category_url', $slug)->where('status', 1)->firstOrFail();

        $query = Post::with('categoryRelation')
            ->where('category', $category->id)
            ->where('post_type', 'blogs')
            ->where('status', 1);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('post_title', 'like', "%{$search}%")
                    ->orWhere('post_heading', 'like', "%{$search}%")
                    ->orWhere('post_subheading', 'like', "%{$search}%")
                    ->orWhere('overview', 'like', "%{$search}%");
            });
        }

        $posts = $query->orderBy('created_at', 'desc')->orderBy('id', 'desc')->paginate(9);
        if ($request->filled('search')) {
            $posts->appends($request->only('search'));
        }

        return view('frontend.category', compact('category', 'posts'));
    }

    /**
     * GET /{any} — catch-all page resolver (registered last in routes/web.php,
     * excluding admin/*). Ported from the source app's implementation: resolves
     * 1, 2, or 3 segment nested paths via `parent_post`, then hands off to the
     * templates/template picker via layouts/content.blade.php. If the resolved
     * post turns out to be a blog post (post_type = 'blogs'), defers to blogShow()
     * so /{slug} for a blog post behaves the same as /blog/{slug}.
     */
    public function show(Request $request, $any = '')
    {
        if (Str::startsWith($any, 'storage/')) {
            abort(404);
        }

        $segments = array_values(array_filter(explode('/', trim($any, '/')), fn ($s) => $s !== ''));
        $post = null;

        if (count($segments) === 0) {
            return $this->home();
        } elseif (count($segments) === 1) {
            $slug = $segments[0];
            $post = Post::with('details')
                ->where('post_url', $slug)
                ->whereNull('parent_post')
                ->whereIn('post_type', ['page', 'blogs'])
                ->where('status', 1)
                ->first();
        } elseif (count($segments) === 2) {
            [$parentSlug, $childSlug] = $segments;
            $parent = Post::where('post_url', $parentSlug)->whereNull('parent_post')->where('status', 1)->first();
            if ($parent) {
                $post = Post::with('details')
                    ->where('post_url', $childSlug)
                    ->where('parent_post', $parent->id)
                    ->whereIn('post_type', ['page', 'blogs'])
                    ->where('status', 1)
                    ->first();
            }
        } elseif (count($segments) === 3) {
            [$parentSlug, $childSlug, $subChildSlug] = $segments;
            $parent = Post::where('post_url', $parentSlug)->whereNull('parent_post')->where('status', 1)->first();
            if ($parent) {
                $child = Post::where('post_url', $childSlug)->where('parent_post', $parent->id)->where('status', 1)->first();
                if ($child) {
                    $post = Post::with('details')
                        ->where('post_url', $subChildSlug)
                        ->where('parent_post', $child->id)
                        ->whereIn('post_type', ['page', 'blogs'])
                        ->where('status', 1)
                        ->first();
                }
            }
        }

        if (!$post) {
            abort(404);
        }

        if ($post->post_type === 'blogs') {
            return $this->blogShow($post->post_url);
        }

        return view('layouts.content', compact('post'));
    }
}
