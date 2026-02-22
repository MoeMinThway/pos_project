<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    //
            //    $table->string('name');
            // $table->bigInteger("price");
            // $table->longText("description");
            // $table->integer("category_id");
            // $table->integer("stock");
            // $table->string("image");
        protected $fillable = ['name', 'price',  'description','category_id','stock','image'];
}
