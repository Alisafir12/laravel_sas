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
        Schema::create('deliveries', function (Blueprint $table) {
            $table->id();
            $table->enum('delivery_type', ['single', 'multiple'])->default('single');
            $table->string('loading_location');
            $table->decimal('loading_lat', 10, 8)->nullable();
            $table->decimal('loading_lng', 11, 8)->nullable();
            $table->string('delivery_location_1');
            $table->decimal('delivery_lat_1', 10, 8)->nullable();
            $table->decimal('delivery_lng_1', 11, 8)->nullable();
            $table->string('delivery_location_2')->nullable();
            $table->decimal('delivery_lat_2', 10, 8)->nullable();
            $table->decimal('delivery_lng_2', 11, 8)->nullable();
            $table->unsignedBigInteger('truck_type');
            $table->integer('quantity')->default(1);
            $table->date('pickup_date');
            $table->time('pickup_time');
            $table->text('cargo_type');
            $table->decimal('cargo_value', 10, 2);
            $table->decimal('total_price', 10, 2)->nullable();
            $table->enum('status', ['pending', 'confirmed', 'in_progress', 'completed', 'cancelled'])->default('pending');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->timestamps();
            
            $table->foreign('truck_type')->references('id')->on('truck_types')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deliveries');
    }
};
