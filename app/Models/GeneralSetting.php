<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GeneralSetting extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'email', 'phone', 'address', 'about', 'meta_title', 'meta_description', 'meta_keywords', 'facebook', 'instagram', 'twitter', 'tiktok', 'youtube'];
}
