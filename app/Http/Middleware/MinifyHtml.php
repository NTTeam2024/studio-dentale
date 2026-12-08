<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class MinifyHtml {
    public function handle(Request $request, Closure $next): Response {
        $response = $next($request);
        if (
            $response instanceof \Illuminate\Http\Response &&
            str_contains((string) $response->headers->get('Content-Type'), 'text/html')
        ) {
            if (true) {
                $output = $response->getContent();
                preg_match_all('#<(script|style|pre|textarea)(.*?)>(.*?)</\1>#is', $output, $matches);
                $placeholders = [];
                foreach ($matches[0] as $i => $original) {
                    $key = "@@PLACEHOLDER_{$i}@@";
                    $placeholders[$key] = $original;
                    $output = str_replace($original, $key, $output);
                }
                $output = preg_replace('/<!--(.|\s)*?-->/', '', $output);
                $output = preg_replace('/\>[^\S ]+/s', '>', $output); 
                $output = preg_replace('/[^\S ]+\</s', '<', $output);
                $output = preg_replace('/\s{2,}/', ' ', $output);
                foreach ($placeholders as $key => $original) {
                    $output = str_replace($key, $original, $output);
                }
                $response->setContent($output);
            }
        }
        return $response;
    }
}