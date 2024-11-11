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
            $table->string('company_name')->nullable();
            $table->text('product_description')->nullable();
            $table->string('product_link')->nullable();
            $table->text('product_instructions')->nullable();
            $table->string('product_file')->nullable();
            $table->string('product_logo')->nullable();
            $table->string('video_type')->nullable();
            $table->boolean('add_video_to_creator')->default(false);
            $table->string('video_shot');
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
