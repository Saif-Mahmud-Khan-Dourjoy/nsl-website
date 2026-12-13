<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('company_label', 60);
            $table->text('quote');
            $table->string('person_name', 120);
            $table->string('designation', 120);
            $table->string('company', 120);
            $table->string('location', 120)->nullable();
            $table->string('photo')->nullable();
            $table->string('video_url')->nullable();
            $table->boolean('is_placeholder')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('testimonials');
    }
};
