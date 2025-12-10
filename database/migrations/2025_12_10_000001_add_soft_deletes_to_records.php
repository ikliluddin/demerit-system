<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('offense_records', function (Blueprint $table) {
            if (!Schema::hasColumn('offense_records', 'deleted_at')) {
                $table->softDeletes();
            }
            if (!Schema::hasColumn('offense_records', 'deleted_by')) {
                $table->unsignedBigInteger('deleted_by')->nullable()->after('assigned_by');
            }
        });

        Schema::table('contribution_records', function (Blueprint $table) {
            if (!Schema::hasColumn('contribution_records', 'deleted_at')) {
                $table->softDeletes();
            }
            if (!Schema::hasColumn('contribution_records', 'deleted_by')) {
                $table->unsignedBigInteger('deleted_by')->nullable()->after('assigned_by');
            }
        });
    }

    public function down(): void
    {
        Schema::table('offense_records', function (Blueprint $table) {
            if (Schema::hasColumn('offense_records', 'deleted_by')) {
                $table->dropColumn('deleted_by');
            }
            if (Schema::hasColumn('offense_records', 'deleted_at')) {
                $table->dropSoftDeletes();
            }
        });

        Schema::table('contribution_records', function (Blueprint $table) {
            if (Schema::hasColumn('contribution_records', 'deleted_by')) {
                $table->dropColumn('deleted_by');
            }
            if (Schema::hasColumn('contribution_records', 'deleted_at')) {
                $table->dropSoftDeletes();
            }
        });
    }
};

