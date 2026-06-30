<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;
    protected $guarded = [];

    // Relasi balik ke Produk
    public function product()
    {
        return $this->belongsTo(Product::class)->withTrashed();
    }
}