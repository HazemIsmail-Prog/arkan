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
        Schema::create('trs', function (Blueprint $table) {
            $table->id();
            $table->string('tr_number');
            $table->string('revision')->default('00');
            $table->date('date');
            $table->string('project_title');
            $table->string('consultant')->nullable();
            $table->string('contract_no')->nullable();
            $table->string('contractor')->nullable();
            $table->text('engineer_approval_comments')->nullable();
            $table->timestamps();

            $table->unique(['tr_number', 'revision']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trs');
    }
};
