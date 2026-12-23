<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * Tech stack section, managed in the admin:
 * - technologies: icons for the two scrolling rows (row 1 or 2; null = only used on phase cards);
 * - tech_phases: the numbered cards under the rows (title + "Produces" tags);
 * - tech_phase_technology: the tools shown on each card.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('technologies', function (Blueprint $table) {
            $table->id();
            $table->string('name', 80);
            $table->string('icon');
            $table->unsignedTinyInteger('row')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });

        Schema::create('tech_phases', function (Blueprint $table) {
            $table->id();
            $table->string('title', 80);
            $table->json('produces');
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });

        Schema::create('tech_phase_technology', function (Blueprint $table) {
            $table->foreignId('tech_phase_id')->constrained()->cascadeOnDelete();
            $table->foreignId('technology_id')->constrained()->cascadeOnDelete();

            $table->primary(['tech_phase_id', 'technology_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tech_phase_technology');
        Schema::dropIfExists('tech_phases');
        Schema::dropIfExists('technologies');
    }
};
