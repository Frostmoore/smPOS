<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fiscal_receipts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_id')->constrained()->cascadeOnDelete();
            $table->foreignId('store_id')->constrained()->cascadeOnDelete();
            $table->string('receipt_number', 50);
            $table->longText('xml_payload')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->string('response_code', 20)->nullable();
            $table->string('sdi_message_id', 100)->nullable();
            $table->enum('status', ['draft', 'pending', 'sent', 'accepted', 'rejected', 'error'])->default('draft');
            $table->text('error_message')->nullable();
            $table->timestamps();
            $table->index(['store_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fiscal_receipts');
    }
};
