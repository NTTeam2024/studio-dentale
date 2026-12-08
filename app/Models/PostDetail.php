<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PostDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'post_id',
        'post_content',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'custom_schema',
    ];

    public function post()
    {
        return $this->belongsTo(Post::class);
    }
}
