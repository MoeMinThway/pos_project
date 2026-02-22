<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActionLog extends Model
{
    //         $table->integer("user_id");
    // $table->integer("post_id");
    // $table->text("action");
    protected $fillable = ['user_id', 'post_id',  'action'];
}
