<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('amanat_releases', function (Blueprint $table) {
            $table->id();
            $table->string('version_name');
            $table->unsignedInteger('version_code')->unique();
            $table->text('changelog_bn')->nullable();
            $table->text('changelog_en')->nullable();
            $table->string('download_url')->default('https://ibrahimmonir.com/amanat');
            $table->string('apk_path')->nullable();
            $table->timestamp('released_at')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
        });

        // Seed current live release (v3.4) so version.json never goes blank.
        DB::table('amanat_releases')->insert([
            'version_name' => '3.4',
            'version_code' => 9,
            'changelog_bn' => "• নতুন আপডেট এলে অ্যাপ খুললেই জানতে পারবে\n• About থেকে নিজে আপডেট চেক করা যাবে",
            'changelog_en' => "• Get notified in-app when a new update arrives\n• Check for updates manually from About",
            'download_url' => 'https://ibrahimmonir.com/amanat',
            'apk_path' => null,
            'released_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('amanat_releases');
    }
};
