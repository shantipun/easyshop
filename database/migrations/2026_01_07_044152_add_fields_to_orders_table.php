<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::table('orders', function (Blueprint $table) {
       
        $table->text('shipping_address')->nullable();
        $table->string('payment_method')->nullable();
        $table->string('payment_status')->default('pending');
        $table->decimal('sub_total', 10, 2)->default(0);
        $table->decimal('discount', 5, 2)->default(0);
   
    });
}

public function down()
{
    Schema::table('orders', function (Blueprint $table) {
        $table->dropColumn([
             'shipping_address', 'payment_method', 
            'payment_status', 'sub_total', 'discount'
        ]);
    });
}
};
