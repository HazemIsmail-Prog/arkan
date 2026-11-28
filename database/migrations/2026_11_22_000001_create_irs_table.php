<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('irs', function (Blueprint $table) {
            $table->id();
            $table->string('ir_number');
            $table->string('revision')->default('00');
            $table->date('date');
            $table->string('project_title');
            $table->string('engineer')->nullable();
            $table->string('contract_no')->nullable();
            $table->string('contractor')->nullable();
            $table->string('inspection_time_hour')->nullable();
            $table->string('inspection_time_minute')->nullable();
            $table->date('inspection_date')->nullable();
            $table->text('description')->nullable();
            $table->string('attachment_reference')->nullable();
            $table->string('ir_no_electrical')->nullable();
            $table->string('ir_no_ff_ph')->nullable();
            $table->string('ir_no_hvac')->nullable();
            $table->string('ir_no_special_roofing')->nullable();
            $table->string('ir_no_other_work')->nullable();
            $table->string('approval')->nullable();
            $table->text('engineer_comments')->nullable();
            $table->timestamps();

            $table->unique(['ir_number', 'revision']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('irs');
    }
};
