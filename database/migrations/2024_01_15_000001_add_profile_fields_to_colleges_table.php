<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('colleges', function (Blueprint $table) {
            $table->string('thumbnail')->nullable()->after('logo');
            $table->json('youtube_videos')->nullable()->after('facilities');
            $table->json('documents')->nullable()->after('youtube_videos');
            $table->string('established_year', 10)->nullable()->after('website');
            $table->string('affiliation')->nullable()->after('established_year');
            $table->string('college_type')->nullable()->after('affiliation');
        });
    }

    public function down(): void
    {
        Schema::table('colleges', function (Blueprint $table) {
            $table->dropColumn(['thumbnail', 'youtube_videos', 'documents', 'established_year', 'affiliation', 'college_type']);
        });
    }
};
