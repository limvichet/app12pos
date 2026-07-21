<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    protected $table = 'pos_companies';

    protected $fillable = [
        'id','name','address','phone','email','fax','created_at','created_by','updated_by','updated_at',
    ];


}
