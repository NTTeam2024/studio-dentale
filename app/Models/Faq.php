<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    protected $fillable = [
        'post_id',
        'question',
        'answer',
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
}
