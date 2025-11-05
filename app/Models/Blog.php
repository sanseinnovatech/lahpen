<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Blog extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul', 'konten', 'kategori', 'is_published', 'meta_title', 'meta_description', 'meta_keywords', 'thumbnail_path', 'slug',
    ];

    public static function boot()
    {
        parent::boot();

        static::creating(function ($blog) {
            $blog->slug = Str::slug($blog->judul);
        });

        static::updating(function ($blog) {
            $blog->slug = Str::slug($blog->judul);
        });
    }
}
