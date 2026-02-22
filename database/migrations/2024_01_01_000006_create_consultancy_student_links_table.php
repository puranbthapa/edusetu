<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * CRITICAL: This table enforces the business rule that students 
     * MUST be linked to a consultancy before any application can be submitted.
     */
    public function up(): void
    {
        Schema::create('consultancy_student_links', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->foreignId('consultancy_id')->constrained()->onDelete('cascade');
            $table->enum('status', ['pending', 'accepted', 'rejected'])->default('pending');
            $table->timestamp('requested_at')->useCurrent();
            $table->timestamp('responded_at')->nullable();
            $table->foreignId('responded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('student_message')->nullable();
            $table->text('consultancy_notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('student_id');
            $table->index('consultancy_id');
            $table->index('status');
            
            // Prevent duplicate active links
            $table->unique(['student_id', 'consultancy_id', 'status'], 'csl_student_consultancy_status_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consultancy_student_links');
    }
};
