<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use App\Models\Post;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        require_once app_path('Support/helpers.php');
    }

    public function boot(): void
    {
        if (config('app.url') && config('app.url') !== 'http://localhost') {
            URL::forceRootUrl(config('app.url'));
        }

        View::composer('*', function ($view) {
            $currentPath = trim(Request::path(), '/');

            if (($view->getName() && str_starts_with($view->getName(), 'errors::')) ||
                Str::startsWith($currentPath, ['admin', 'backend', 'frontend', 'storage'])) {
                return;
            }

            $menuItems = collect();
            $post = null;

            try {
                $menuItems = Post::where('is_menu', true)->where('status', '1')->orderBy('priority', 'asc')->get();
                $segments = array_filter(explode('/', $currentPath));

                if ($currentPath === '') {
                    $post = Post::with('details')->where('post_url', '')->whereIn('post_type', ['page', 'blogs'])->where('status', 1)->first();
                } elseif (count($segments) === 1) {
                    $slug = $segments[0];
                    if ($slug === 'blog') {
                         $post = Post::with('details')->where('post_url', 'blog')->where('status', 1)->first();
                    } else {
                        $post = Post::with('details')->where('post_url', $slug)->whereNull('parent_post')->whereIn('post_type', ['page', 'blogs'])->where('status', 1)->first();
                    }
                } elseif (count($segments) === 2) {
                    [$parentSlug, $childSlug] = $segments;
                    if ($parentSlug === 'blog') {
                        $post = Post::with('details')->where('post_url', $childSlug)->where('post_type', 'blogs')->where('status', 1)->first();
                    } elseif ($parentSlug !== 'category') {
                        $parent = Post::where('post_url', $parentSlug)->whereNull('parent_post')->where('status', 1)->first();
                        if ($parent) {
                            $post = Post::with('details')->where('post_url', $childSlug)->where('parent_post', $parent->id)->whereIn('post_type', ['page', 'blogs'])->where('status', 1)->first();
                        }
                    }
                } elseif (count($segments) === 3) {
                    [$parentSlug, $childSlug, $subChildSlug] = $segments;
                    $parent = Post::where('post_url', $parentSlug)->whereNull('parent_post')->where('status', 1)->first();
                    if ($parent) {
                        $child = Post::where('post_url', $childSlug)->where('parent_post', $parent->id)->where('status', 1)->first();
                        if ($child) {
                            $post = Post::with('details')->where('post_url', $subChildSlug)->where('parent_post', $child->id)->whereIn('post_type', ['page', 'blogs'])->where('status', 1)->first();
                        }
                    }
                }
            } catch (\Throwable $e) {
                $menuItems = collect();
                $post = null;
            }

            // Meta details (safe when no matching post is found)
            $metaDetails = optional(optional($post)->details);
            $pageTitle = optional($post)->post_title ?? '';
            $metaTitle = $metaDetails->meta_title ?? ($pageTitle ? $pageTitle . ' | Studio Dentale' : 'Studio Dentale');
            $metaKeywords = $metaDetails->meta_keywords ?? '';
            $metaDescription = $metaDetails->meta_description ?? '';

            $view->with([
                'menuItems' => $menuItems,
                'meta_title' => $metaTitle,
                'meta_keywords' => $metaKeywords,
                'meta_description' => $metaDescription,
            ]);
        });
    }

}
