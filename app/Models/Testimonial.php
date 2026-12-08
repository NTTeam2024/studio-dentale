<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Testimonial extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'post_id',
        'type',
        'patient_name',
        'patient_location',
        'treatment_name',
        'rating',
        'content',
        'video_url',
        'youtube_id',
        'avatar',
        'priority',
        'status',
    ];

    protected $casts = [
        'rating' => 'integer',
        'priority' => 'integer',
        'status' => 'integer',
    ];

    public function post()
    {
        return $this->belongsTo(Post::class);
    }

    public function scopeLive($query)
    {
        return $query->where('status', 1);
    }

    public function scopeText($query)
    {
        return $query->where('type', 'text');
    }

    public function scopeVideo($query)
    {
        return $query->where('type', 'video');
    }

    /**
     * Helper to extract YouTube video ID from various YouTube URL formats.
     */
    public static function extractYoutubeId(?string $url): ?string
    {
        if (empty($url)) {
            return null;
        }

        // Match shorts format: youtube.com/shorts/{id}
        if (preg_match('/shorts\/([a-zA-Z0-9_-]+)/i', $url, $matches)) {
            return $matches[1];
        }

        // Match standard watch format: youtube.com/watch?v={id}
        if (preg_match('/v=([a-zA-Z0-9_-]+)/i', $url, $matches)) {
            return $matches[1];
        }

        // Match short url format: youtu.be/{id}
        if (preg_match('/youtu\.be\/([a-zA-Z0-9_-]+)/i', $url, $matches)) {
            return $matches[1];
        }

        // Match embed format: youtube.com/embed/{id}
        if (preg_match('/embed\/([a-zA-Z0-9_-]+)/i', $url, $matches)) {
            return $matches[1];
        }

        return trim($url);
    }
}
