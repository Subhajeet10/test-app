<?php

namespace App\Models;
use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'product_id',
    'product_model',
    'product_price',
    'product_actual_price',
    'product_description',
    'product_description2',
    'product_feature',
    'status',
    'updated_by',
])]
class Product extends Model
{
    // Table name
     use LogsActivity;
    protected $table = 'products';

    protected $primaryKey = 'Id';

    protected function casts(): array
    {
        return [
            // Save a PHP array as JSON, and read it back as an array
            'product_feature' => 'array',
        ];
    }
}