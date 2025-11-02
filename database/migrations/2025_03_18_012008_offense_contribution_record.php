<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Rekod Kesalahan (Offense)
        Schema::create('offense_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->foreignId('offense_id')->constrained('offenses')->onDelete('cascade');
            $table->integer('demerit')->nullable(); // ambil nilai semasa dari offense
            $table->text('description')->nullable();
            $table->foreignId('assigned_by')->nullable()->constrained('users')->onDelete('set null'); // siapa assign
            $table->timestamps();
        });

        // Rekod Sumbangan (Contribution)
        Schema::create('contribution_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->foreignId('contribution_id')->constrained('contributions')->onDelete('cascade');
            $table->integer('merit')->nullable(); // ambil nilai semasa dari contribution
            $table->text('description')->nullable();
            $table->foreignId('assigned_by')->nullable()->constrained('users')->onDelete('set null'); // siapa assign
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('offense_records');
        Schema::dropIfExists('contribution_records');
    }
};
    