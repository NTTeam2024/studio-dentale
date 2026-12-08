<?php

if (! function_exists('clean_wp_content')) {
    /**
     * Strip WordPress/Elementor-era formatting (inline `style`/`class`
     * attributes, embedded `<style>`/`<script>` blocks) out of imported
     * post_content HTML, so it inherits the site's own `.article-body`
     * typography instead of fighting it with the old theme's inline rules.
     */
    function clean_wp_content(?string $html): string
    {
        if (empty($html)) {
            return '';
        }

        $doc = new \DOMDocument();
        libxml_use_internal_errors(true);
        $doc->loadHTML(
            '<?xml encoding="utf-8" ?><div>' . $html . '</div>',
            LIBXML_NOERROR | LIBXML_NOWARNING
        );
        libxml_clear_errors();

        // The injected wrapper is always the first (and only top-level) <div>.
        $root = $doc->getElementsByTagName('div')->item(0);

        $xpath = new \DOMXPath($doc);

        foreach (['style', 'script'] as $tag) {
            foreach (iterator_to_array($doc->getElementsByTagName($tag)) as $node) {
                $node->parentNode?->removeChild($node);
            }
        }

        foreach ($xpath->query('//*[@style or @class or @id]') as $node) {
            $node->removeAttribute('style');
            $node->removeAttribute('class');
            $node->removeAttribute('id');
        }

        $out = '';
        foreach (iterator_to_array($root->childNodes) as $child) {
            $out .= $doc->saveHTML($child);
        }

        return $out;
    }
}

if (! function_exists('site_url')) {
    /**
     * Generate canonical URLs with a trailing slash for HTML pages / routes,
     * matching the canonical trailing-slash URL structure.
     */
    function site_url(?string $path = ''): string
    {
        if (empty($path) || $path === '/' || $path === '') {
            return url('/') . '/';
        }

        // Return external / special protocol URLs as-is
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, 'tel:') || str_starts_with($path, 'mailto:') || str_starts_with($path, '#')) {
            return $path;
        }

        $fragment = '';
        if (str_contains($path, '#')) {
            [$path, $fragment] = explode('#', $path, 2);
            $fragment = '#' . $fragment;
        }

        $query = '';
        if (str_contains($path, '?')) {
            [$path, $query] = explode('?', $path, 2);
            $query = '?' . $query;
        }

        $clean = trim($path, '/');

        if ($clean === '') {
            return url('/') . '/' . $query . $fragment;
        }

        // Do not append trailing slash to file assets (e.g. sitemap.xml, images)
        if (pathinfo($clean, PATHINFO_EXTENSION)) {
            return url($clean) . $query . $fragment;
        }

        return url($clean) . '/' . $query . $fragment;
    }
}
