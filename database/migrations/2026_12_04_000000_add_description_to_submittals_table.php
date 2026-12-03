<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('submittals', function (Blueprint $table) {
            $table->text('description')->nullable()->after('date');
        });

        // Some existing types already stored a top-level description in
        // template_data (IR). Keep that value available on the new column so
        // old records still show it in the listing and report.
        DB::table('submittals')
            ->select(['id', 'template_data'])
            ->orderBy('id')
            ->chunkById(500, function ($records): void {
                foreach ($records as $record) {
                    $templateData = json_decode((string) $record->template_data, true);

                    if (! is_array($templateData) || ! array_key_exists('description', $templateData)) {
                        continue;
                    }

                    $description = $templateData['description'];

                    if (! is_scalar($description) || trim((string) $description) === '') {
                        continue;
                    }

                    DB::table('submittals')
                        ->where('id', $record->id)
                        ->update(['description' => (string) $description]);
                }
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('submittals', function (Blueprint $table) {
            $table->dropColumn('description');
        });
    }
};
