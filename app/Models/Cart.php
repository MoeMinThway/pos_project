<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    //     $table->integer("product_id");
            //   $table->integer("user_id");
            //    $table->integer("qty");
        protected $fillable = ['product_id', 'user_id',  'qty'];
}
