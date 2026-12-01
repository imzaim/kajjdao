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
    Schema::create('works', function (Blueprint $table) {
        $table->id();
        
        // সম্পর্ক
        $table->foreignId('customer_id')->constrained('users')->cascadeOnDelete();
        $table->foreignId('service_id')->constrained()->cascadeOnDelete();
        $table->foreignId('agent_id')->nullable()->constrained('agent_profiles')->nullOnDelete();
        
        // কাজের বিবরণ
        $table->string('title');
        $table->text('description');
        $table->string('district', 50);
        $table->string('from_address')->nullable();
        $table->string('to_address')->nullable();
        $table->boolean('is_inter_district')->default(false);
        $table->enum('urgency', ['normal', 'express'])->default('normal');
        
        // আর্থিক
        $table->unsignedInteger('service_charge')->default(0);
        $table->unsignedInteger('travel_charge')->default(0);
        $table->unsignedInteger('product_cost')->default(0);
        $table->enum('payment_method', ['bkash', 'nagad', 'cash', 'bank'])->default('bkash');
        $table->enum('escrow_status', ['held', 'released', 'refunded'])->default('held');
        
        // স্ট্যাটাস
        $table->enum('status', ['new', 'assigned', 'enroute', 'working', 'done', 'cancelled'])
              ->default('new');
        $table->timestamp('stage_at')->nullable();
        
        // অন্যান্য
        $table->boolean('manual')->default(false);
        $table->unsignedTinyInteger('rating')->nullable();
        $table->boolean('archived')->default(false);
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('works');
    }
};
