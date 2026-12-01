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
        Schema::create('agent_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();

            // পরিচয়
            $table->string('district', 50);
            $table->string('nid_masked', 20)->nullable();
            $table->string('vehicle')->nullable();

            // দক্ষতা ও পরিসংখ্যান
            $table->json('skills')->nullable();
            $table->decimal('rating', 3, 2)->default(0);
            $table->unsignedInteger('jobs_done')->default(0);
            $table->unsignedInteger('earnings')->default(0);

            // KYC চেকলিস্ট (৪টি আইটেম)
            $table->boolean('kyc_nid')->default(false);
            $table->boolean('kyc_selfie')->default(false);
            $table->boolean('kyc_references')->default(false);
            $table->boolean('kyc_training')->default(false);

            // অবস্থা
            $table->enum('status', ['pending', 'verified', 'suspended', 'rejected'])
                ->default('pending');
            $table->text('rejection_reason')->nullable();
            $table->boolean('is_online')->default(false);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agent_profiles');
    }
};
