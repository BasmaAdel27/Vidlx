<?php

use App\Models\Order;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->enum('status', Order::STATUSES);
            $table->string('transaction_num')->nullable();
            $table->string('product_name')->nullable();
            $table->text('product_desc')->nullable();
            $table->string('product_link')->nullable();
            $table->text('product_instructions')->nullable();
            $table->string('product_img')->nullable();
            $table->string('product_logo')->nullable();
            $table->enum('video_type', Order::VIEDO_TYPES)->nullable();
            $table->boolean('add_video_to_creator')->default(false);
            $table->enum('video_shot', ['landscape', 'portrait']);
            $table->text('scene_details')->nullable();
            $table->text('note')->nullable();
            $table->date('delivery_date')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
