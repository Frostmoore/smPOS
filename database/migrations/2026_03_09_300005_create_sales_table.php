<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained()->cascadeOnDelete();
            $table->foreignId('session_id')->constrained('cash_sessions');
            $table->foreignId('operator_id')->constrained('users');
            $table->foreignId('customer_id')->nullable()->constrained('customers')->nullOnDelete();
            $table->string('sale_number', 50)->unique();
            $table->decimal('subtotal', 10, 2)->default(0);       // lordo pre-sconto
            $table->decimal('discount_amount', 10, 2)->default(0);
            $table->decimal('discount_percent', 5, 2)->default(0);
            $table->json('vat_breakdown')->nullable();              // {"22": {"taxable":x,"vat":y}, ...}
            $table->decimal('total_taxable', 10, 2)->default(0);
            $table->decimal('total_vat', 10, 2)->default(0);
            $table->decimal('total', 10, 2)->default(0);
            $table->enum('payment_method', ['cash', 'card', 'mixed'])->default('cash');
            $table->enum('status', ['draft', 'completed', 'refunded', 'cancelled'])->default('draft');
            $table->string('fiscal_receipt_number', 50)->nullable();
            $table->enum('sdi_status', ['pending', 'sent', 'accepted', 'rejected', 'error'])->default('pending');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->index(['store_id', 'status']);
            $table->index('sale_number');
        });

        Schema::create('sale_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->string('product_name');
            $table->string('product_sku', 100)->nullable();
            $table->decimal('quantity', 10, 3)->default(1);
            $table->decimal('unit_price', 10, 4);
            $table->decimal('vat_rate', 5, 2)->default(22.00);
            $table->decimal('discount_percent', 5, 2)->default(0);
            $table->decimal('line_subtotal', 10, 2);  // unit_price * qty
            $table->decimal('line_discount', 10, 2)->default(0);
            $table->decimal('line_taxable', 10, 2);   // subtotal - discount (base imponibile)
            $table->decimal('line_vat', 10, 2);       // vat su taxable
            $table->decimal('line_total', 10, 2);     // taxable + vat
            $table->timestamps();
        });

        Schema::create('sale_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_id')->constrained()->cascadeOnDelete();
            $table->enum('method', ['cash', 'card']);
            $table->decimal('amount', 10, 2);
            $table->decimal('amount_tendered', 10, 2)->nullable(); // solo cash: importo dato
            $table->decimal('change_given', 10, 2)->default(0);   // solo cash: resto
            $table->string('transaction_ref', 100)->nullable();    // solo card
            $table->timestamp('paid_at')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sale_payments');
        Schema::dropIfExists('sale_items');
        Schema::dropIfExists('sales');
    }
};
