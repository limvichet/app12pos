<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'pos_products';
    public $timestamps = true;

    protected $fillable = [
        'id','item','code','barcode','description','brand','price','quantity','quantity_alert','created_by','updated_by','created_at','updated_at'
    ];

}
