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
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            // vendor (seller)
            $table->unsignedBigInteger('vendor_id');

            // product info
            $table->string('name');
            $table->decimal('price', 10, 2);

            // category system
            $table->string('category');      // electronics
            $table->string('subcategory');   // tv, mobile, fridge

            $table->integer('quantity');
            $table->text('description')->nullable();
            $table->string('image')->nullable();

            $table->timestamps();

            // optional foreign key (recommended)
            $table->foreign('vendor_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
