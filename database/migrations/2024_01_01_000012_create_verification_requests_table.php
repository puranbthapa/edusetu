<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('verification_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('requester_id')->constrained('users')->onDelete('cascade');
            $table->enum('entity_type', ['consultancy', 'college']);
            $table->foreignId('entity_id'); // ID of consultancy or college
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->json('documents_submitted')->nullable(); // Array of document paths
            $table->text('additional_info')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('review_notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('requester_id');
            $table->index('status');
            $table->index(['entity_type', 'entity_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('verification_requests');
    }
};
