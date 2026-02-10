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
        Schema::table('job_applications', function (Blueprint $table) {
            $table->foreignId('company_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('recruiter_id')->nullable()->constrained()->onDelete('set null');
            $table->string('work_type')->nullable(); // Remote, Hybrid, Office
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('job_applications', function (Blueprint $table) {
            $table->dropForeign(['company_id']);
            $table->dropForeign(['recruiter_id']);
            $table->dropColumn(['company_id', 'recruiter_id', 'work_type']);
        });
    }
};
