<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tables holding generated submittal documents.
     */
    private array $tables = ['trs', 'irs', 'rfssas', 'rfsas', 'mirs'];

    public function up(): void
    {
        foreach ($this->tables as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->foreignId('created_by')->nullable()->after('id')->constrained('users')->nullOnDelete();
                $table->foreignId('actioned_by')->nullable()->after('created_by')->constrained('users')->nullOnDelete();
                $table->timestamp('actioned_at')->nullable()->after('actioned_by');
            });
        }
    }

    public function down(): void
    {
        foreach ($this->tables as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->dropConstrainedForeignId('created_by');
                $table->dropConstrainedForeignId('actioned_by');
                $table->dropColumn('actioned_at');
            });
        }
    }
};
