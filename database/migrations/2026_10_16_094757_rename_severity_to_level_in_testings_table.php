
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('testings', function (Blueprint $table) {
            $table->renameColumn('severity', 'level');
        });
    }

    public function down(): void
    {
        Schema::table('testings', function (Blueprint $table) {
            $table->renameColumn('level', 'severity');
        });
    }
};
