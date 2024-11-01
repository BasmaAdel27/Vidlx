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
        Schema::create('filming_locations', function (Blueprint $table) {
            $table->id();
            $table->boolean('status')->default(false);
            $table->timestamps();
        });
        Schema::create('filming_location_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('filming_location_id')->constrained('filming_locations')->cascadeOnDelete();
            $table->string('name');
            $table->string('locale')->index();
            $table->unique(['filming_location_id', 'locale']);

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('filming_location_translations');
        Schema::dropIfExists('filming_locations');
    }
};
