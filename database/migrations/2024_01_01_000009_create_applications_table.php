<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * CRITICAL TABLE: Enforces consultancy-mediated application rule
     * 
     * Business Rule: consultancy_id is REQUIRED and NOT NULL
     * This ensures NO student can apply directly without a consultancy
     */
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            
            // Core relationships - consultancy_id is REQUIRED (NOT NULL)
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->foreignId('consultancy_id')->constrained()->onDelete('cascade'); // REQUIRED FIELD
            $table->foreignId('college_id')->constrained()->onDelete('cascade');
            $table->foreignId('course_id')->constrained()->onDelete('cascade');
            
            // Application tracking
            $table->string('application_number')->unique();
            $table->enum('status', [
                'submitted',
                'under_review',
                'documents_requested',
                'interview_scheduled',
                'offer_issued',
                'rejected',
                'waitlisted',
                'accepted_by_student',
                'fees_paid',
                'registered'
            ])->default('submitted');
            
            // Submission details
            $table->foreignId('submitted_by')->constrained('users')->onDelete('cascade'); // Consultancy staff user
            $table->timestamp('submitted_at')->useCurrent();
            
            // Additional documents/notes
            $table->text('cover_letter')->nullable();
            $table->text('consultancy_remarks')->nullable();
            $table->text('college_remarks')->nullable();
            
            // Decision tracking
            $table->timestamp('decision_made_at')->nullable();
            $table->foreignId('decided_by')->nullable()->constrained('users')->nullOnDelete();
            
            // Offer letter
            $table->string('offer_letter_path')->nullable();
            $table->date('offer_valid_until')->nullable();
            
            $table->timestamps();
            $table->softDeletes();

            // Indexes for performance
            $table->index('student_id');
            $table->index('consultancy_id');
            $table->index('college_id');
            $table->index('status');
            $table->index('application_number');
            
            // Prevent duplicate applications
            $table->unique(['student_id', 'course_id', 'consultancy_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
