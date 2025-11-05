<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PopupCard extends Model
{
    use HasFactory;

    protected $table = 'popup_cards'; // Explicitly specify the table name
    protected $fillable = ['name', 'detail', 'image_path', 'promo_id'];

    public function promo()
    {
        return $this->belongsTo(Promo::class);
    }
}

