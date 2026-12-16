<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('achievements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('study_program_id')->nullable()->constrained()->nullOnDelete();
            $table->string('student_name');
            $table->string('competition_name');
            $table->string('level', 20);
            $table->string('award', 50);
            $table->unsignedSmallInteger('year');
            $table->string('certificate_path')->nullable();
            $table->timestamps();

            $table->index(['level', 'year']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('achievements');
    }
};
