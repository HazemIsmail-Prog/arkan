<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rfsas', function (Blueprint $table) {
            $table->id();
            $table->string('rfsa_number');
            $table->string('revision')->default('00');
            $table->date('date');
            $table->string('project_title');
            $table->string('engineer')->nullable();
            $table->string('contract_no')->nullable();
            $table->string('contractor')->nullable();
            $table->string('subcontractor')->nullable();
            $table->string('specification_ref')->nullable();
            $table->string('job_description')->nullable();
            $table->text('address')->nullable();
            $table->json('attachment_types')->nullable();
            $table->string('other_attachments')->nullable();
            $table->string('approval')->nullable();
            $table->text('engineer_response')->nullable();
            $table->timestamps();

            $table->unique(['rfsa_number', 'revision']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rfsas');
    }
};
