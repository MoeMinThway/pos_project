<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    //         $table->string("account_number");
            // $table->string("account_name");
            // $table->char("type",20);
        protected $fillable = ['account_number', 'account_name',  'type'];
}
