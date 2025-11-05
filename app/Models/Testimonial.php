<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'testimony', 'rating', 'photo', 'facebook', 'instagram', 'twitter', 'tiktok', 'youtube'];
}
