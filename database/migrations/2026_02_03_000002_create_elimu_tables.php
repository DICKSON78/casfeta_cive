<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Study papers/resources table
        Schema::create('study_papers', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('course')->nullable(); // Course name
            $table->tinyInteger('year_of_study')->nullable(); // 1-4
            $table->string('subject')->nullable(); // Subject/module name
            $table->enum('paper_type', ['exam', 'test', 'assignment', 'notes', 'other'])->default('exam');
            $table->string('academic_year')->nullable(); // e.g., 2024/2025
            $table->string('file_path')->nullable(); // Path to uploaded file
            $table->string('file_name')->nullable(); // Original file name
            $table->string('file_type')->nullable(); // PDF, DOC, etc.
            $table->unsignedBigInteger('file_size')->nullable(); // File size in bytes
            $table->unsignedInteger('downloads')->default(0); // Download count
            $table->unsignedInteger('views')->default(0); // View count
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->onDelete('set null');
            $table->boolean('is_approved')->default(false); // Needs admin approval
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('study_papers');
    }
};
