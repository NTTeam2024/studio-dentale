<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Template extends Model
{
    use HasFactory;

    // Table name (optional if it follows Laravel's convention)
    protected $table = 'templates';

    // Mass assignable fields
    protected $fillable = [
        'template_name',
        'template_url',
        'upload_by',
        'edit_by',
        'status',
    ];

    public function uploader()
    {
        return $this->belongsTo(User::class , 'upload_by');
    }

    public function posts()
    {
        return $this->hasMany(Post::class, 'template');
    }
}
