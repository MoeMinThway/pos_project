<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rating extends Model
{
    //
    //  $table->integer("product_id");
    //       $table->integer("user_id");
    //        $table->integer("count");
    protected $fillable = ['product_id', 'user_id',  'count'];
}
