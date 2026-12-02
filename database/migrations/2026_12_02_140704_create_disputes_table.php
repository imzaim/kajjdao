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
    Schema::create('disputes', function (Blueprint $table) {
        $table->id();

        $table->foreignId('work_id')->constrained()->cascadeOnDelete();

        // কে অভিযোগ করেছে
        $table->enum('reported_by', ['customer', 'agent', 'admin'])->default('customer');

        // ধরন ও অগ্রাধিকার
        $table->enum('category', ['delay', 'quality', 'behavior', 'payment', 'damage'])->default('delay');
        $table->enum('priority', ['high', 'medium', 'low'])->default('medium');

        // অবস্থা
        $table->enum('status', ['open', 'investigating', 'resolved', 'rejected'])->default('open');

        // বক্তব্য
        $table->text('description');
        $table->text('agent_response')->nullable();

        // নিষ্পত্তি
        $table->text('resolution_note')->nullable();
        $table->enum('resolution_type', ['refund', 'release', 'warning', 'reject'])->nullable();
        $table->decimal('refund_amount', 12, 2)->nullable();

        // SLA (প্রপোজাল ধাপ ৯১: ২৪ ঘণ্টায় সাড়া, ৭ দিনে সমাধান)
        $table->timestamp('sla_deadline')->nullable();
        $table->timestamp('resolved_at')->nullable();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('disputes');
    }
};
