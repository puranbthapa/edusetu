<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->enum('document_type', [
                'passport', 
                'citizenship', 
                'academic_certificate', 
                'transcript', 
                'recommendation_letter', 
                'personal_statement',
                'ielts',
                'toefl',
                'other'
            ]);
            $table->string('file_name');
            $table->string('file_path');
            $table->string('file_type')->nullable();
            $table->integer('file_size')->nullable(); // in KB
            $table->boolean('is_verified')->default(false);
            $table->timestamps();
            $table->softDeletes();

            $table->index('student_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_documents');
    }
};
