<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    use HasFactory;

    protected $table = 'categories';

    // Fields that are mass assignable
    protected $fillable = [
        'category_title',
        'category_url',
        'category_content',
        'parent_category',
        'feature_image',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'custom_schema',
        'upload_by',
        'edit_by',
        'status',
    ];

    public function posts() {
        return $this->hasMany(Post::class, 'category');
    }

    public function parent() {
        return $this->belongsTo(Category::class, 'parent_category');
    }
    public function children() {
        return $this->hasMany(Category::class, 'parent_category');
    }
    public function uploader() {
        return $this->belongsTo(User::class, 'upload_by');
    }
}
