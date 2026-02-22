<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;



return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        //   'user_name' => $request->name,
        // "phone" => $request->phone,
        // "address" => $request->address,
        // 'payment_method' => $request->paymentType,
        // 'order_code' => $request->orderCode,
        // 'total_amt' => $request->totalAmount,
        Schema::create('payment_histories', function (Blueprint $table) {
            $table->id();

            $table->string('user_name');
            $table->string('phone');
            $table->string('address');
            $table->string('payment_method');
            $table->string('payslipImage');
            $table->string('order_code');
            $table->string('total_amt');




            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_histories');
    }
};
