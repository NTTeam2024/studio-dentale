<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class PracticeGallery extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'category',
        'image',
        'priority',
        'status',
    ];

    protected $casts = [
        'priority' => 'integer',
        'status' => 'integer',
    ];

    public function scopeLive($query)
    {
        return $query->where('status', 1);
    }

    public function getCategorySlugAttribute()
    {
        return Str::slug($this->category ?: 'clinic');
    }

    public function getCategoryTitleAttribute()
    {
        return Str::title(str_replace('-', ' ', $this->category ?: 'Clinic'));
    }
}
