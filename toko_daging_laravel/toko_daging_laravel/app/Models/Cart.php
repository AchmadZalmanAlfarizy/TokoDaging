<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $table = 'cart';

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'product_id',   // kalau ada di DB
        'name',
        'price',
        'quantity',
        'image',
    ];

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Product (kalau ada product_id)
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
