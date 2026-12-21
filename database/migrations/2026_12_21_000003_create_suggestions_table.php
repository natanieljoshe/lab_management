<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('suggestions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('ticket_code', 30)->unique();
            $table->foreignUuid('reporter_id')->constrained('users')->cascadeOnDelete();
            $table->foreignUuid('period_id')->nullable()->constrained('periods')->nullOnDelete();
            $table->string('category', 30)->default('OTHER');
            $table->foreignUuid('lab_id')->nullable()->constrained('labs')->nullOnDelete();
            $table->string('title');
            $table->text('description');
            $table->string('attachment_path', 255)->nullable();
            $table->string('status', 30)->default('SUBMITTED');
            $table->foreignUuid('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('admin_response')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('status', 'suggestions_status_idx');
            $table->index('category', 'suggestions_category_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('suggestions');
    }
};
