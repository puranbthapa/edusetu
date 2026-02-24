<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Commission Structures: Define how colleges compensate consultancies
 * 
 * A college can set:
 * - A DEFAULT commission for all courses (course_id = NULL)
 * - Per-COURSE overrides (course_id = specific course)
 * 
 * Commission can be percentage-based (% of tuition) or a flat amount.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('commission_structures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('college_id')->constrained()->onDelete('cascade');
            $table->foreignId('course_id')->nullable()->constrained()->onDelete('cascade');
            
            // Commission type: 'percentage' or 'flat'
            $table->enum('type', ['percentage', 'flat'])->default('percentage');
            
            // For percentage: value is 0-100 (e.g. 10 = 10% of tuition fee)
            // For flat: value is the amount in currency
            $table->decimal('value', 10, 2)->default(0);
            $table->string('currency', 10)->default('NPR');
            
            // Optional description / notes
            $table->string('description')->nullable();
            
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            // A college can have only one active commission per course (or one default)
            $table->unique(['college_id', 'course_id'], 'unique_college_course_commission');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('commission_structures');
    }
};
