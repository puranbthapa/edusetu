<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Commission Payments: Track actual commission amounts owed/paid per application
 * 
 * A commission payment is generated when an application reaches a qualifying
 * status (e.g. 'fees_paid' or 'registered'). The college then marks it as paid.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('commission_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained()->onDelete('cascade');
            $table->foreignId('college_id')->constrained()->onDelete('cascade');
            $table->foreignId('consultancy_id')->constrained()->onDelete('cascade');
            $table->foreignId('commission_structure_id')->nullable()->constrained()->onDelete('set null');
            
            // Computed commission amount
            $table->decimal('tuition_fee', 10, 2)->default(0);
            $table->enum('commission_type', ['percentage', 'flat']);
            $table->decimal('commission_rate', 10, 2)->default(0);  // The rate/value used
            $table->decimal('commission_amount', 10, 2);             // Final computed $$$
            $table->string('currency', 10)->default('NPR');
            
            // Payment status tracking
            $table->enum('status', ['pending', 'approved', 'paid', 'disputed', 'cancelled'])->default('pending');
            
            // Payment details (filled when paid)
            $table->string('payment_reference')->nullable();
            $table->string('payment_method')->nullable();  // bank_transfer, cheque, etc.
            $table->date('paid_at')->nullable();
            $table->foreignId('paid_by')->nullable()->constrained('users')->onDelete('set null');
            
            // Notes
            $table->text('college_notes')->nullable();
            $table->text('consultancy_notes')->nullable();
            
            $table->timestamps();
            
            // One commission payment per application
            $table->unique('application_id', 'unique_application_commission');
            
            // Indexes for common queries
            $table->index(['college_id', 'status']);
            $table->index(['consultancy_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('commission_payments');
    }
};
