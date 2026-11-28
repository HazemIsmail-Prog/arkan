<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('irs', 'approval')) {
            return;
        }

        Schema::table('irs', function (Blueprint $table) {
            $table->string('approval')->nullable()->after('ir_no_other_work');
        });
    }

    public function down(): void
    {
        if (! Schema::hasColumn('irs', 'approval')) {
            return;
        }

        Schema::table('irs', function (Blueprint $table) {
            $table->dropColumn('approval');
        });
    }
};
