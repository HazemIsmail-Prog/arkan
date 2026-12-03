<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('attachments', function (Blueprint $table) {
            // Null means the attachment is visible to every company,
            // preserving the visibility of attachments created before this
            // feature. A JSON array restricts it to the listed company IDs.
            $table->json('visible_companies')->nullable()->after('is_confidential');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attachments', function (Blueprint $table) {
            $table->dropColumn('visible_companies');
        });
    }
};
