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
    Schema::create('payments', function (Blueprint $table) {
        $table->id();
        
        // সম্পর্ক
        $table->foreignId('work_id')->constrained()->cascadeOnDelete();
        
        // তথ্য
        $table->unsignedInteger('amount'); // পয়সা/টাকা
        $table->enum('type', ['service_charge', 'product_cost', 'refund'])->default('service_charge');
        $table->enum('method', ['bkash', 'nagad', 'cash', 'bank'])->default('cash');
        $table->enum('status', ['pending', 'completed', 'failed'])->default('pending');
        
        // রেফারেন্স (গেটওয়ে ট্রানজেকশন আইডি)
        $table->string('transaction_id')->nullable();
        $table->timestamp('paid_at')->nullable();
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
