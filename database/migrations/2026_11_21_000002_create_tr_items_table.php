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
        Schema::create('tr_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tr_id')->constrained('trs')->cascadeOnDelete();
            $table->string('qty')->nullable();
            $table->string('reference')->nullable();
            $table->string('item_seq')->nullable();
            $table->text('description')->nullable();
            $table->string('type')->nullable();
            $table->string('submitted_for')->nullable();
            $table->string('action')->nullable();
            $table->unsignedInteger('sort_order');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tr_items');
    }
};
