<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fruit extends Model
{
    use HasFactory;

    protected $table = 'fruits';

    protected $fillable = [
        'fruit_name',
        'category',
        'price_per_kilogram',
        'stock_quantity',
        'description',
        'availability'
    ];
}