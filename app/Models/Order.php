<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    //
    //  $table->integer("product_id");
    //         $table->integer("user_id");
    //         $table->integer("count");
    //         $table->string("status");
    //         $table->string("order_code");


        protected $fillable = ['product_id', 'user_id',  'count','status','order_code'];
        
}
