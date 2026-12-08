<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class SmileTransformation extends Model
{
    protected $fillable = [
        'post_id',
        'category_name',
        'before_image',
        'after_image',
        'image',
        'priority',
        'status',
    ];

    protected $casts = [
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

    public function getCategoryTitleAttribute()
    {
        if (!empty($this->category_name)) {
            return $this->category_name;
        }
        return $this->post?->post_title ?? 'General';
    }

    public function getCategorySlugAttribute()
    {
        if (!empty($this->category_name)) {
            return Str::slug($this->category_name);
        }
        return $this->post?->post_url ?? 'general';
    }

    public function getBeforeUrlAttribute()
    {
        return $this->before_image ?: $this->image;
    }

    public function getAfterUrlAttribute()
    {
        return $this->after_image ?: $this->image;
    }
}
