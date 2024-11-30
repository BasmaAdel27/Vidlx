<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('creators', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->string('address')->nullable();
            $table->integer('step')->default(1);
            $table->enum('method_of_filming', ['mobile', 'camera'])->default('mobile');
            $table->json('filming_locations')->nullable();
            $table->text('reason_for_reject')->nullable();
            $table->integer('price')->nullable();
            $table->integer('followers_num')->nullable();
            $table->json('categories')->nullable();
            $table->string('instagram')->nullable();
            $table->string('snapchat')->nullable();
            $table->string('facebook')->nullable();
            $table->string('tiktok')->nullable();
            $table->string('linkedin')->nullable();
            $table->string('twitter')->nullable();
            $table->boolean('hide_social_media')->default(true);
            $table->boolean('accept_gifts')->nullable();
            $table->softDeletes();
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('creators');
    }
};
