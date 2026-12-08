<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Post extends Model
{
    use HasFactory;

    protected $casts = [
        'is_menu' => 'boolean',
        'priority' => 'integer',
        'status' => 'integer',
        'published_at' => 'datetime',
    ];

    protected $fillable = [
        'post_title',
        'post_url',
        'post_heading',
        'post_subheading',
        'overview',
        'published_at',
        'post_type',
        'parent_post',
        'template',
        'category',
        'feature_image',
        'is_menu',
        'priority',
        'upload_by',
        'edit_by',
        'status',
        'created_at',
        'updated_at',
    ];

    // Relationship: Each Post has one PostDetail
    public function details() {
        return $this->hasOne(PostDetail::class, 'post_id');
    }

    public function categoryRelation() {
        return $this->belongsTo(Category::class, 'category');
    }

    public function template() {
        return $this->belongsTo(Template::class, 'template');
    }

    public function parent() {
        return $this->belongsTo(Post::class, 'parent_post');
    }

    public function children() {
        return $this->hasMany(Post::class, 'parent_post');
    }

    public function uploader() {
        return $this->belongsTo(User::class, 'upload_by');
    }

    public function faqs() {
        return $this->hasMany(Faq::class)->where('status', 1)->orderBy('priority');
    }

    public function smileTransformations() {
        return $this->hasMany(SmileTransformation::class)->where('status', 1)->orderBy('priority');
    }

    public function scopeLive($query)
    {
        return $query->where('status', 1);
    }

    public function scopeTrashed($query)
    {
        return $query->where('status', 2);
    }

    public function scopeMenu($query)
    {
        return $query->where('is_menu', true)->orderBy('priority');
    }

    /**
     * The date to actually show/sort by — the real publish date (e.g. from
     * the source WordPress post) when known, falling back to created_at
     * only for posts that never had one set (hand-authored pages).
     */
    public function getDisplayDateAttribute()
    {
        return $this->created_at;
    }
}
