<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    //  $table->integer("user_id");
            // $table->string("title");
            // $table->longText("message");
        protected $fillable = ['user_id', 'title',  'message'];
}
