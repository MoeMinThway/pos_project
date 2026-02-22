<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Discount extends Model
{
    //
    //  $table->integer("product_id");
        //     $table->integer("rate");
        protected $fillable = ['product_id', 'rate'];
}
