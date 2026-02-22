<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    //

            //  $table->integer("product_id");
            //  $table->integer("user_id");
            //  $table->longText('messsage');
        protected $fillable = ['product_id', 'user_id',  'message'];
}
