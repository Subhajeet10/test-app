<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'customer_id',
    'name',
    'email',
    'phone',
    'address',
    'status',
    'updated_by',
])]
class Customer extends Model
{
    
    protected $table = 'customer';
    
 

  
}