<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::connection()->getDriverName() !== 'mysql' || !Schema::hasColumn('agents', 'phone')) {
            return;
        }

        DB::statement('ALTER TABLE agents MODIFY phone VARCHAR(40) NULL');
    }

    public function down(): void
    {
        throw new RuntimeException('Agent phone numbers may contain prefixes that cannot be converted to integers.');
    }
};
