<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderDetails extends Model
{
    protected $table = 'pos_order_details';
    public $timestamps = true;


    protected $fillable = [
        'id','order_id','product_id','quantity','unit_price','amount','discount','created_by','updated_by','created_at','updated_at'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

}
