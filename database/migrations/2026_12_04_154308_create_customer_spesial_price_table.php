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
        Schema::create('customer_spesial_price', function (Blueprint $table) {
            $table->id();
            // relasi ke product
            $table->unsignedBigInteger('product_id')->constrained()->cascadeOnDelete();

            // relasi ke customer
            $table->unsignedBigInteger('customer_id')->constrained()->cascadeOnDelete();

            $table->foreign('customer_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('product_id')->references('id')->on('product')->onDelete('cascade');

            // harga spesial
            $table->decimal('price', 15, 2);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_spesial_price');
    }
};
