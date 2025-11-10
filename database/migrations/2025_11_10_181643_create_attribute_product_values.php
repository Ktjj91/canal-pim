<?php

use App\Models\Product;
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
        Schema::create('attribute_product_values', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(\App\Models\Attribute::class);
            $table->foreignIdFor(Product::class);
            $table->string('local',10)->nullable();
            $table->string('scope',32)->nullable();
            $table->longText('value');
            $table->unique(['attribute_id','product_id','local','scope']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attribute_product_values');
    }
};
