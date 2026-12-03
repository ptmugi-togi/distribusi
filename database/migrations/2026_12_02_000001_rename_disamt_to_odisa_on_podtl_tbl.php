<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('podtl_tbl', 'disamt') && !Schema::hasColumn('podtl_tbl', 'odisa')) {
            Schema::table('podtl_tbl', function (Blueprint $table) {
                $table->renameColumn('disamt', 'odisa');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('podtl_tbl', 'odisa') && !Schema::hasColumn('podtl_tbl', 'disamt')) {
            Schema::table('podtl_tbl', function (Blueprint $table) {
                $table->renameColumn('odisa', 'disamt');
            });
        }
    }
};
