<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lab_sessions', function (Blueprint $table) {
            if (!Schema::hasColumn('lab_sessions', 'group_label')) {
                $table->string('group_label', 20)->nullable()->after('session_type');
            }
            if (!Schema::hasColumn('lab_sessions', 'enrollment')) {
                $table->unsignedSmallInteger('enrollment')->nullable()->after('group_label');
            }
        });
    }

    public function down(): void
    {
        Schema::table('lab_sessions', function (Blueprint $table) {
            if (Schema::hasColumn('lab_sessions', 'enrollment')) {
                $table->dropColumn('enrollment');
            }
            if (Schema::hasColumn('lab_sessions', 'group_label')) {
                $table->dropColumn('group_label');
            }
        });
    }
};
