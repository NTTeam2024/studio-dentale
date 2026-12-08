<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Redirect as CustomRedirect;
use Symfony\Component\HttpFoundation\Response;

class CanonicalAndRedirectMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Only run for GET / HEAD requests
        if (!$request->isMethod('get') && !$request->isMethod('head')) {
            return $next($request);
        }

        $path = '/' . ltrim($request->path(), '/'); // e.g. /about-us or /

        // Do not intercept admin routes or static assets
        if (str_starts_with($path, '/admin') || str_starts_with($path, '/storage') || str_starts_with($path, '/build') || str_starts_with($path, '/frontend') || str_starts_with($path, '/assets') || str_starts_with($path, '/css') || str_starts_with($path, '/js') || str_starts_with($path, '/images') || str_starts_with($path, '/uploads')) {
            return $next($request);
        }

        // 1. Check Custom Admin Redirect Rules
        $searchPaths = array_unique([
            $path,
            rtrim($path, '/'),
            rtrim($path, '/') . '/',
            ltrim($path, '/'),
        ]);

        $customRedirect = CustomRedirect::where('status', 1)
            ->whereIn('from_url', $searchPaths)
            ->first();

        if ($customRedirect) {
            $toUrl = $customRedirect->to_url;
            if (!str_starts_with($toUrl, 'http://') && !str_starts_with($toUrl, 'https://')) {
                $toUrl = '/' . ltrim($toUrl, '/');
                if (!str_ends_with($toUrl, '/') && !pathinfo($toUrl, PATHINFO_EXTENSION)) {
                    $toUrl .= '/';
                }
            }
            return redirect($toUrl, $customRedirect->status_code ?: 301);
        }

        // 2. Canonical HTTPS / Domain, Slashes, & /public/ Enforcement
        $rawUri = $_SERVER['REQUEST_URI'] ?? $request->getRequestUri();
        $uriParts = explode('?', $rawUri, 2);
        $uriPath = $uriParts[0];
        $queryString = isset($uriParts[1]) ? '?' . $uriParts[1] : '';

        // Collapse multiple consecutive slashes (e.g. // or /// -> /)
        $cleanPath = preg_replace('#/{2,}#', '/', $uriPath);

        // Strip /public/ prefix if present
        if (str_starts_with($cleanPath, '/public/')) {
            $cleanPath = '/' . substr($cleanPath, 8);
        } elseif ($cleanPath === '/public') {
            $cleanPath = '/';
        }

        $hasExtension = (bool) pathinfo($cleanPath, PATHINFO_EXTENSION);
        if ($cleanPath !== '/' && !str_ends_with($cleanPath, '/') && !$hasExtension) {
            $cleanPath .= '/';
        }

        $host = $request->getHost();
        $isProductionHost = in_array($host, ['studiodentale.org', 'www.studiodentale.org']);
        $shouldRedirect = false;

        // If path changed due to multiple slashes, /public/ removal, or missing trailing slash
        if ($cleanPath !== $uriPath) {
            $uriPath = $cleanPath;
            $shouldRedirect = true;
        }

        // If on production host: enforce HTTPS and non-www
        if ($isProductionHost) {
            $scheme = $request->getScheme();
            if ($scheme !== 'https' || $host !== 'studiodentale.org') {
                $shouldRedirect = true;
            }
            if ($shouldRedirect) {
                $targetUrl = 'https://studiodentale.org' . $uriPath . $queryString;
                return redirect()->away($targetUrl, 301);
            }
        } elseif ($shouldRedirect) {
            $targetUrl = $request->getSchemeAndHttpHost() . $uriPath . $queryString;
            return redirect()->away($targetUrl, 301);
        }

        return $next($request);
    }
}
