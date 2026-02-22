<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admin_actions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admin_id')->constrained('users')->onDelete('cascade');
            $table->enum('action_type', [
                'verify_consultancy',
                'verify_college',
                'suspend_account',
                'activate_account',
                'resolve_dispute',
                'delete_content',
                'other'
            ]);
            $table->string('target_type'); // Model class name
            $table->unsignedBigInteger('target_id');
            $table->text('reason')->nullable();
            $table->json('details')->nullable();
            $table->timestamps();

            $table->index('admin_id');
            $table->index(['target_type', 'target_id']);
            $table->index('action_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_actions');
    }
};
