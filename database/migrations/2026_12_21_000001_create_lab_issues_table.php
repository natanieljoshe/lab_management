<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lab_issues', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('ticket_code', 30)->unique();
            $table->foreignUuid('reporter_id')->constrained('users')->cascadeOnDelete();
            $table->foreignUuid('period_id')->nullable()->constrained('periods')->nullOnDelete();
            $table->string('category', 30)->default('OTHER');
            $table->foreignUuid('lab_id')->nullable()->constrained('labs')->nullOnDelete();
            $table->string('location_note', 255)->nullable();
            $table->string('subject');
            $table->text('description');
            $table->string('attachment_path', 255)->nullable();
            $table->string('status', 30)->default('OPEN');
            $table->foreignUuid('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->string('external_target', 30)->nullable();
            $table->text('external_note')->nullable();
            $table->boolean('is_anonymous')->default(false);
            $table->text('rejection_reason')->nullable();
            $table->foreignUuid('converted_repair_id')->nullable()->constrained('repairs')->nullOnDelete();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('status', 'lab_issues_status_idx');
            $table->index('category', 'lab_issues_category_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lab_issues');
    }
};
