<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mirs', function (Blueprint $table) {
            $table->id();
            $table->string('mir_number');
            $table->string('revision')->default('00');
            $table->date('date');
            $table->string('project_title');
            $table->string('engineer')->nullable();
            $table->string('contract_no')->nullable();
            $table->string('contractor')->nullable();
            $table->text('material_description')->nullable();
            $table->text('material_used_for')->nullable();
            $table->string('approved_transmittal_no')->nullable();
            $table->string('specification_reference')->nullable();
            $table->string('tender_drawing_no')->nullable();
            $table->string('approved_shop_drawing_no')->nullable();
            $table->string('item_total_qty_required')->nullable();
            $table->string('preset_qty_delivered')->nullable();
            $table->string('previous_qty_delivered')->nullable();
            $table->string('total_qty_delivered_to_date')->nullable();
            $table->string('attachment_reference')->nullable();
            $table->string('test_mill_certificates')->nullable();
            $table->string('copy_of_packing_list')->nullable();
            $table->string('copy_of_purchase_order')->nullable();
            $table->string('copy_of_invoice_customs')->nullable();
            $table->string('other')->nullable();
            $table->string('inspection_location')->nullable();
            $table->date('inspection_date')->nullable();
            $table->text('engineer_approval_comments')->nullable();
            $table->timestamps();

            $table->unique(['mir_number', 'revision']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mirs');
    }
};
