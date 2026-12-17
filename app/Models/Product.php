<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    // The products table has no updated_at column
    const UPDATED_AT = null;

    protected $fillable = [
        'user_id', 'name', 'category', 'unit', 'measurement_value',
        'item_price', 'unit_price', 'stock_quantity', 'low_stock_threshold',
        'cloud_id',
    ];
}