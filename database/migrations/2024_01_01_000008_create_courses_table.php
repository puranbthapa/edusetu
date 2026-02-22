<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('college_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('code')->nullable();
            $table->enum('level', ['certificate', 'diploma', 'bachelor', 'master', 'phd']);
            $table->text('description')->nullable();
            $table->string('duration'); // e.g., "4 years", "2 years"
            $table->decimal('tuition_fee', 10, 2)->nullable();
            $table->string('currency')->default('NPR');
            $table->json('eligibility_criteria')->nullable();
            $table->date('intake_start')->nullable();
            $table->date('intake_end')->nullable();
            $table->integer('available_seats')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index('college_id');
            $table->index('level');
            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
