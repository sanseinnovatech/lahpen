<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;


class Pemberitahuan extends Model
{
    use HasFactory;

    protected $table = 'pemberitahuan';
    protected $fillable = ['judul', 'konten', 'status','thumbnail'];

    // Map status to readable values
    protected $statusMapping = [
        0 => 'Draft',
        1 => 'Published',
    ];

    // Mutator to convert 'Draft' or 'Published' to 0 or 1
    public function setStatusAttribute($value)
    {
        $mapping = [
            'Draft' => 0,
            'Published' => 1,
        ];
        $this->attributes['status'] = $mapping[$value] ?? $value;
    }

    // Accessor to convert 0 or 1 to 'Draft' or 'Published'
    public function getStatusAttribute($value)
    {
        return $this->statusMapping[$value] ?? $value;
    }
    public function getThumbnailUrlAttribute()
{
    return $this->thumbnail_path
        ? Storage::url('internet_package/' . $this->thumbnail_path)
        : asset('default-image.jpg');
}
}
