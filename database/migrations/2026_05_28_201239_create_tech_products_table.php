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
        Schema::create('tech_products', function (Blueprint $table) {
            $table->id();
	    $table->string('name');       // add product name
            $table->string('category');   // add category
            $table->string('brand');      // add brand
            $table->decimal('price', 10, 2); // add price
            $table->integer('stock');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tech_products');
    }
};
