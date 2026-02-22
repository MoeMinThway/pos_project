<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentHistory extends Model
{
    //
    //   $table->string('user_name');
    //         $table->string('phone');
    //         $table->string('');
    //         $table->string('payment_method');
    //         $table->string('payslipImage');
    //         $table->string('order_code');
    //         $table->string('total_amt');
      protected $fillable = ['user_name', 'phone',  'address','payment_method','payslipImage','order_code','total_amt'];

}
