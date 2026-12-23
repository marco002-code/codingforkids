<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('participants', 'event_year')) {
            Schema::table('participants', function (Blueprint $table) {
                $table->string('event_year', 10)->default('2026')->after('reg_code')->index();
            });

            DB::table('participants')->whereNull('event_year')->orWhere('event_year', '')->update([
                'event_year' => '2026',
            ]);
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('participants', 'event_year')) {
            Schema::table('participants', function (Blueprint $table) {
                $table->dropColumn('event_year');
            });
        }
    }
};
