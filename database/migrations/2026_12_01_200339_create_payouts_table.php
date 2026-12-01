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
    Schema::create('payouts', function (Blueprint $table) {
        $table->id();
        
        // সম্পর্ক (এজেন্টের প্রোফাইলের সাথে)
        $table->foreignId('agent_id')->constrained('agent_profiles')->cascadeOnDelete();
        
        // তথ্য
        $table->unsignedInteger('amount'); // পয়সা/টাকা
        $table->enum('method', ['bkash', 'nagad', 'bank'])->default('bkash');
        $table->enum('status', ['pending', 'approved', 'paid', 'rejected'])->default('pending');
        
        // রেফারেন্স ও সময়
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
        Schema::dropIfExists('payouts');
    }
};
