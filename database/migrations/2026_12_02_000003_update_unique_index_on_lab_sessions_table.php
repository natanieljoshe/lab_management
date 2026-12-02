<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Ensure foreign keys on schedule_id & class_section_id have dedicated indexes before dropping old composite unique index
        $indexes = collect(DB::select('SHOW INDEX FROM lab_sessions'))->pluck('Key_name')->unique();

        Schema::table('lab_sessions', function (Blueprint $table) use ($indexes) {
            if (! $indexes->contains('lab_sessions_schedule_id_idx')) {
                $table->index('schedule_id', 'lab_sessions_schedule_id_idx');
            }
            if (! $indexes->contains('lab_sessions_class_section_id_idx')) {
                $table->index('class_section_id', 'lab_sessions_class_section_id_idx');
            }
        });

        if ($indexes->contains('lab_sessions_schedule_id_class_section_id_session_type_unique')) {
            Schema::table('lab_sessions', function (Blueprint $table) {
                $table->dropUnique('lab_sessions_schedule_id_class_section_id_session_type_unique');
            });
        }

        if (! $indexes->contains('lab_sessions_sched_sec_type_group_unique')) {
            Schema::table('lab_sessions', function (Blueprint $table) {
                $table->unique(
                    ['schedule_id', 'class_section_id', 'session_type', 'group_label'],
                    'lab_sessions_sched_sec_type_group_unique'
                );
            });
        }
    }

    public function down(): void
    {
        $indexes = collect(DB::select('SHOW INDEX FROM lab_sessions'))->pluck('Key_name')->unique();

        if ($indexes->contains('lab_sessions_sched_sec_type_group_unique')) {
            Schema::table('lab_sessions', function (Blueprint $table) {
                $table->dropUnique('lab_sessions_sched_sec_type_group_unique');
            });
        }

        if (! $indexes->contains('lab_sessions_schedule_id_class_section_id_session_type_unique')) {
            Schema::table('lab_sessions', function (Blueprint $table) {
                $table->unique(
                    ['schedule_id', 'class_section_id', 'session_type'],
                    'lab_sessions_schedule_id_class_section_id_session_type_unique'
                );
            });
        }
    }
};
