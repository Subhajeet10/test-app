<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\LogsActivity;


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
    use LogsActivity;

    protected $table = 'customer';
    
 

  
}