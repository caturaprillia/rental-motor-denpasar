<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeoSetting extends Model
{
    protected $fillable = [
        'page',
        'title',
        'description',
        'og_title',
        'og_description',
        'og_image',
    ];
}