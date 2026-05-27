<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdvisoryPost extends Model
{
    protected $fillable = [
        'title_en', 'title_hi', 'title_pa',
        'content_en', 'content_hi', 'content_pa',
        'image',
        'published_at',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];
}
