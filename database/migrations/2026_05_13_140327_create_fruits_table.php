<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations
     */
    public function up(): void
    {
        Schema::create('fruits', function (Blueprint $table) {

            $table->id();

            $table->string('fruit_name');

            $table->string('category');

            $table->decimal(
                'price_per_kilogram',
                10,
                2
            );

            $table->integer(
                'stock_quantity'
            );

            $table->text(
                'description'
            )->nullable();

            $table->boolean(
                'availability'
            )->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations
     */
    public function down(): void
    {
        Schema::dropIfExists('fruits');
    }
};