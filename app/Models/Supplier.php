<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $table = 'pos_suppliers';

    protected $fillable = [
        'id','name','address','phone','email','created_by','updated_by','created_at','updated_at'
    ];

}
