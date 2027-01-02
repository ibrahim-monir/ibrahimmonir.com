<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('users') || ! Schema::hasColumn('users', 'role')) {
            return;
        }

        // Quran Academy needs student/teacher roles; the original enum only
        // allowed admin/client, which made enrollment fail with a DB error.
        if (DB::connection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY role ENUM('admin','client','student','teacher') NOT NULL DEFAULT 'client'");
        }
        // SQLite (tests) has no enum constraint to change.
    }

    public function down(): void
    {
        if (DB::connection()->getDriverName() === 'mysql' && Schema::hasTable('users')) {
            DB::statement("UPDATE users SET role='client' WHERE role IN ('student','teacher')");
            DB::statement("ALTER TABLE users MODIFY role ENUM('admin','client') NOT NULL DEFAULT 'client'");
        }
    }
};
