<?php

use App\Enums\KindEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('media_assets', function (Blueprint $table) {
            $table->id();
           $table->morphs('mediable');
            $table->string("path");
            $table->enum('kind', KindEnum::cases())->default('image');
            $table->string("alt")->nullable();
            $table->unsignedInteger("position")->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('media_asset');
    }
};
