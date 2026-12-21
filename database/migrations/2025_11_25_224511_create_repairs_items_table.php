<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('repairs_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuidMorphs('itemable');
            $table->string('location_snapshot', 255)->nullable();

            $table->text('issue_description');
            $table->string('attachment_path', 255)->nullable();
            $table->string('status', 30)->default('PENDING');

            $table->foreignUuid('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->string('external_target', 30)->nullable();
            $table->text('external_note')->nullable();

            $table->text('repair_notes')->nullable();
            $table->text('internal_notes')->nullable();
            $table->text('resolution_reason')->nullable();

            $table->foreignUuid('repair_id')->constrained('repairs')->cascadeOnDelete();

            $table->dateTime('started_at')->nullable();
            $table->dateTime('completed_at')->nullable();

            $table->unique(['itemable_type', 'itemable_id', 'repair_id']);
            $table->index('status', 'repairs_items_status_idx');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('repairs_items');
    }
};
