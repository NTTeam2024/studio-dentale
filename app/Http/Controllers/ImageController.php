<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;
use Intervention\Image\Facades\Image;

class ImageController extends Controller
{
    private $cachePath = 'cache/';
    private $cacheExpiry = 30 * 24 * 60 * 60; // 30 days

    public function process(Request $request)
    {
        $imageUrl = urldecode($request->query('image'));
        $width = (int)$request->query('width');
        $height = (int)$request->query('height');
        $format = strtolower($request->query('format', 'webp'));
        $quality = (int)$request->query('quality', 80);

        if (!$imageUrl || !$format) {
            return response('Invalid input!', 400);
        }

        $parsed = parse_url($imageUrl);
        $path = ltrim($parsed['path'] ?? '', '/');
        $imagePath = public_path($path);

        if (!file_exists($imagePath)) {
            return response('Image not found!', 404);
        }

        $allowedFormats = ['png', 'jpg', 'jpeg', 'webp', 'avif'];
        if (!in_array($format, $allowedFormats)) {
            return response('Unsupported format!', 400);
        }

        $fullCachePath = public_path($this->cachePath);
        if (!File::exists($fullCachePath)) {
            File::makeDirectory($fullCachePath, 0775, true);
        }

        $cacheFilename = md5($imageUrl . $width . $height . $format . $quality) . '.' . $format;
        $cachedFile = $fullCachePath . $cacheFilename;

        if (file_exists($cachedFile) && (time() - filemtime($cachedFile)) < $this->cacheExpiry) {
            return Response::file($cachedFile, ['Content-Type' => "image/{$format}"]);
        }

        // Load image
        $image = Image::make($imagePath);

        // Crop manually like CI3
        $origWidth = $image->width();
        $origHeight = $image->height();
        $targetRatio = $width / $height;
        $originalRatio = $origWidth / $origHeight;

        if ($originalRatio > $targetRatio) {
            // Crop width
            $newWidth = intval($origHeight * $targetRatio);
            $cropX = intval(($origWidth - $newWidth) / 2);
            $image->crop($newWidth, $origHeight, $cropX, 0);
        } else {
            // Crop height
            $newHeight = intval($origWidth / $targetRatio);
            $cropY = intval(($origHeight - $newHeight) / 2);
            $image->crop($origWidth, $newHeight, 0, $cropY);
        }

        // Resize to exact width & height
        $image->resize($width, $height);

        // Save
        $image->encode($format, $quality)->save($cachedFile);

        return Response::file($cachedFile, ['Content-Type' => "image/{$format}"]);
    }
}