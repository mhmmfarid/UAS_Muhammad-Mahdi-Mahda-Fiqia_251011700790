<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dessert extends Model
{
    use HasFactory;

    public const KATEGORI = [
        'Cake',
        'Pudding',
        'Es Krim',
        'Minuman Dessert',
        'Tradisional',
    ];

    protected $fillable = [
        'id_dessert',
        'gambar',
        'nama_dessert',
        'komposisi',
        'harga',
        'kategori',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'integer',
        ];
    }

    public function getHargaFormattedAttribute(): string
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }

    public function getGambarUrlAttribute(): string
    {
        return asset('storage/' . $this->gambar);
    }
}
