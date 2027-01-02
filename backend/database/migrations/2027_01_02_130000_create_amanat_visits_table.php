<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('amanat_visits', function (Blueprint $table) {
            $table->id();
            $table->date('visit_date')->unique();
            $table->unsignedInteger('count')->default(0);
            $table->unsignedInteger('unique_count')->default(0);
            $table->timestamps();
        });

        // Daily unique-visitor hashes only — no IP / user-agent stored.
        Schema::create('amanat_visit_hashes', function (Blueprint $table) {
            $table->id();
            $table->date('visit_date');
            $table->char('hash', 64);
            $table->unique(['visit_date', 'hash']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('amanat_visit_hashes');
        Schema::dropIfExists('amanat_visits');
    }
};
