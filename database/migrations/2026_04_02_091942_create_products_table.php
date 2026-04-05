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
            $table->foreignId('company_id')->constrained('companies')->onDelete('cascade');
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
            $table->string('gtin')->unique();
            $table->string('name_en');
            $table->string('name_fr');
            $table->string('desc_en')->nullable();
            $table->string('desc_fr')->nullable();
            $table->string('brand');
            $table->string('origin');
            $table->string('gross_weight');
            $table->string('weight_unit');
            $table->string('image_path');
            $table->boolean('is_hidden');
            $table->timestamps();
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
