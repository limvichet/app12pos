<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $table = 'pos_payments';
    public $timestamps = true;

    protected $fillable = [
        'id','order_id','paid_amount','balance','paid_method','user_id','transaction_date','transaction_amount','created_by','updated_by','created_at','updated_at'
    ];

}
