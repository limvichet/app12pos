<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = 'pos_orders';

    public $timestamps = true;

    protected $fillable = [
        'id','fullname','address','created_by','updated_by','created_at','updated_at'
    ];

    public function orderDetails(){
        // Adjust 'order_id' if your foreign key column uses a different naming convention
        return $this->hasMany(OrderDetails::class, 'order_id');
    }

    public function payment() {
        return $this->hasOne(Payment::class);
    }



}
