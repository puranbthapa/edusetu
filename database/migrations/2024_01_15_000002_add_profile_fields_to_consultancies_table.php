<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('consultancies', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('company_name');
            $table->string('logo')->nullable()->after('website');
            $table->string('thumbnail')->nullable()->after('logo');
            $table->text('description')->nullable()->after('services_offered');
            $table->json('youtube_videos')->nullable()->after('destination_countries');
            $table->json('documents')->nullable()->after('youtube_videos');
            $table->string('established_year', 10)->nullable()->after('city');
        });

        // Generate slugs for existing consultancies
        $consultancies = \App\Models\Consultancy::all();
        foreach ($consultancies as $c) {
            $c->slug = \Illuminate\Support\Str::slug($c->company_name);
            // Ensure uniqueness
            $original = $c->slug;
            $i = 1;
            while (\App\Models\Consultancy::where('slug', $c->slug)->where('id', '!=', $c->id)->exists()) {
                $c->slug = $original . '-' . $i++;
            }
            $c->save();
        }
    }

    public function down(): void
    {
        Schema::table('consultancies', function (Blueprint $table) {
            $table->dropColumn(['slug', 'logo', 'thumbnail', 'description', 'youtube_videos', 'documents', 'established_year']);
        });
    }
};
