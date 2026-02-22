<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consultancy_staff', function (Blueprint $table) {
            $table->id();
            $table->foreignId('consultancy_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('position');
            $table->enum('role', ['admin', 'counselor', 'staff'])->default('staff');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index('consultancy_id');
            $table->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consultancy_staff');
    }
};
