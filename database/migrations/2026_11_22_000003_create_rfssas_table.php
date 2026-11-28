<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rfssas', function (Blueprint $table) {
            $table->id();
            $table->string('rfssa_number');
            $table->string('revision')->default('00');
            $table->date('date');
            $table->string('project_title');
            $table->string('engineer')->nullable();
            $table->string('contract_no')->nullable();
            $table->string('contractor')->nullable();
            $table->string('name')->nullable();
            $table->string('profession')->nullable();
            $table->string('position_in_document')->nullable();
            $table->string('years_of_experience')->nullable();
            $table->string('membership_status')->nullable();
            $table->date('requested_commencement_date')->nullable();
            $table->text('contractor_comments')->nullable();
            $table->string('approval')->nullable();
            $table->text('engineer_comments')->nullable();
            $table->timestamps();

            $table->unique(['rfssa_number', 'revision']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rfssas');
    }
};
