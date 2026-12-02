<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    protected $fillable = [
    'seller_id',
    'cat_id',
    'name',
    'description',
    'image',
    'quantity',
    'price',
];
    public function seller()
{
    return $this->belongsTo(Seller::class);
}
public function category()
{
    return $this->belongsTo(Catigore::class, 'cat_id');
}
public function orderitems()
{
    return $this->hasMany(Orderitem::class);
}
}