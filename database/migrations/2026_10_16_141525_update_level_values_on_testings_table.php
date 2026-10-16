
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('testings')
            ->where('level', 'Low')
            ->update(['level' => 'Level 1']);

        DB::table('testings')
            ->where('level', 'Medium')
            ->update(['level' => 'Level 2']);

        DB::table('testings')
            ->where('level', 'High')
            ->update(['level' => 'Level 3']);

        DB::table('testings')
            ->where('level', 'Critical')
            ->update(['level' => 'Level 4']);

        // Level 5 tersedia untuk data baru.
    }

    public function down(): void
    {
        DB::table('testings')
            ->where('level', 'Level 1')
            ->update(['level' => 'Low']);

        DB::table('testings')
            ->where('level', 'Level 2')
            ->update(['level' => 'Medium']);

        DB::table('testings')
            ->where('level', 'Level 3')
            ->update(['level' => 'High']);

        DB::table('testings')
            ->where('level', 'Level 4')
            ->update(['level' => 'Critical']);
    }
};
