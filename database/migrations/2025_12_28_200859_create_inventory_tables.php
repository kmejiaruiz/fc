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
            $table->string('code')->primary();
            $table->string('name');
            $table->string('product_type'); // BASICO | MEDIDA | SIN_INVENTARIO
            $table->timestamps();
        });

        Schema::create('product_variants', function (Blueprint $table) {
            $table->increments('id');
            $table->string('product_code');
            $table->string('size')->nullable(); // S, M, L, XL
            $table->timestamps();

            $table->foreign('product_code')->references('code')->on('products')->cascadeOnDelete();
        });

        Schema::create('units_of_measure', function (Blueprint $table) {
            $table->string('code')->primary(); // e.g., KG, L, PCS
            $table->string('name'); // e.g., Kilogram, Liter, Pieces
            $table->decimal('base_factor', 18, 6); // Conversion factor to base unit
            $table->timestamps();
        });

        Schema::create('lots', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('variant_id');
            $table->decimal('initial_quantity', 18, 4);
            $table->decimal('available_quantity', 18, 4);
            $table->decimal('unit_cost', 18, 4);
            $table->decimal('total_cost', 18, 4);
            $table->date('entry_date')->nullable();
            $table->string('base_unit');
            $table->timestamps();

            $table->foreign('variant_id')->references('id')->on('product_variants')->cascadeOnDelete();
            $table->foreign('base_unit')->references('code')->on('units_of_measure');
        });

        Schema::create('product_prices', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('variant_id');
            $table->decimal('sale_price', 18, 4);
            $table->string('currency')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->timestamps();

            $table->foreign('variant_id')->references('id')->on('product_variants')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_prices');
        Schema::dropIfExists('lots');
        Schema::dropIfExists('units_of_measure');
        Schema::dropIfExists('product_variants');
        Schema::dropIfExists('products');
    }
};
