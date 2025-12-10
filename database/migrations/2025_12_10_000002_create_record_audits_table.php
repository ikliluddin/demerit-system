<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('record_audits', function (Blueprint $table) {
            $table->id();
            $table->string('record_type'); // offense|contribution
            $table->unsignedBigInteger('record_id');
            $table->unsignedBigInteger('student_id');
            $table->unsignedBigInteger('user_id')->nullable(); // actor
            $table->string('action'); // created|deleted|restored
            $table->integer('points_delta')->default(0); // positive for merit, negative for demerit
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('record_audits');
    }
};

