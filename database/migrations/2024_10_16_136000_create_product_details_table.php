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
        Schema::create('product_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('color_id');
            $table->unsignedBigInteger('category_id');
            $table->unsignedBigInteger('size_id');
            $table->unsignedBigInteger('material_id');
            $table->unsignedBigInteger('tag_id');
            $table->string('other_label', '100')->nullable();
            $table->string('other_value', '255')->nullable();
            $table->integer('quantity');
            $table->float('price');
            $table->integer('discount')->default(0);
            $table->unsignedBigInteger('barcode_number');
            $table->integer('status');
            $table->unsignedBigInteger('view')->default(0);
            $table->dateTime('publishing_at')->nullable();
            $table->timestamps();

            // $table->foreignId('product_id')->constrained()->onDelete('cascade');

            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
            $table->foreign('color_id')->references('id')->on('colors')->onDelete('cascade');
            $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade');
            $table->foreign('size_id')->references('id')->on('sizes')->onDelete('cascade');
            $table->foreign('material_id')->references('id')->on('materials')->onDelete('cascade');
            $table->foreign('tag_id')->references('id')->on('tags')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_details');
    }
};
