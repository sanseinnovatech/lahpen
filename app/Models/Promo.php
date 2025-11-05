<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Promo extends Model
{
    use HasFactory;

    // Table name
    protected $table = 'promo';

    // Fillable attributes
    protected $fillable = [
        'judul',
        'deskripsi',
        'mulai',
        'berakhir',
    ];
    public function popupCards()
    {
        return $this->hasMany(PopupCard::class);
    }
}
