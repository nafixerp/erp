<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Sales Orders
        Schema::create('sales_orders', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('order_no', 50);
            $table->foreignId('client_id')->constrained('clients');
            $table->foreignId('salesman_id')->nullable()->constrained('salesmen');
            $table->date('delivery_date')->nullable();
            $table->decimal('subtotal', 15, 2)->default(0);
            $table->decimal('discount_amount', 15, 2)->default(0);
            $table->decimal('tax_amount', 15, 2)->default(0);
            $table->decimal('total_amount', 15, 2)->default(0);
            $table->string('narration', 500)->nullable();
            $table->string('status', 20)->default('pending'); // pending, partial, completed, cancelled
            $table->foreignId('created_by')->nullable();
            $table->timestamps();
        });

        Schema::create('sales_order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sales_order_id')->constrained('sales_orders')->cascadeOnDelete();
            $table->foreignId('item_id')->constrained('items');
            $table->foreignId('color_id')->nullable()->constrained('colors');
            $table->foreignId('size_id')->nullable()->constrained('sizes');
            $table->foreignId('unit_id')->nullable()->constrained('units');
            $table->decimal('quantity', 15, 3)->default(0);
            $table->decimal('dispatched_qty', 15, 3)->default(0);
            $table->decimal('rate', 15, 2)->default(0);
            $table->decimal('amount', 15, 2)->default(0);
            $table->decimal('discount_pct', 5, 2)->default(0);
            $table->string('status', 20)->default('pending');
            $table->timestamps();
        });

        // Purchase Orders
        Schema::create('purchase_orders', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('order_no', 50);
            $table->foreignId('client_id')->constrained('clients');
            $table->date('expected_date')->nullable();
            $table->decimal('subtotal', 15, 2)->default(0);
            $table->decimal('discount_amount', 15, 2)->default(0);
            $table->decimal('tax_amount', 15, 2)->default(0);
            $table->decimal('total_amount', 15, 2)->default(0);
            $table->string('narration', 500)->nullable();
            $table->string('status', 20)->default('pending');
            $table->foreignId('created_by')->nullable();
            $table->timestamps();
        });

        Schema::create('purchase_order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_order_id')->constrained('purchase_orders')->cascadeOnDelete();
            $table->foreignId('item_id')->constrained('items');
            $table->foreignId('color_id')->nullable()->constrained('colors');
            $table->foreignId('size_id')->nullable()->constrained('sizes');
            $table->foreignId('unit_id')->nullable()->constrained('units');
            $table->decimal('quantity', 15, 3)->default(0);
            $table->decimal('received_qty', 15, 3)->default(0);
            $table->decimal('rate', 15, 2)->default(0);
            $table->decimal('amount', 15, 2)->default(0);
            $table->decimal('discount_pct', 5, 2)->default(0);
            $table->string('status', 20)->default('pending');
            $table->timestamps();
        });

        // Quotations
        Schema::create('quotations', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('quotation_no', 50);
            $table->foreignId('client_id')->constrained('clients');
            $table->foreignId('salesman_id')->nullable()->constrained('salesmen');
            $table->date('valid_until')->nullable();
            $table->string('subject', 200)->nullable();
            $table->text('header_notes')->nullable();
            $table->text('footer_notes')->nullable();
            $table->text('terms')->nullable();
            $table->decimal('subtotal', 15, 2)->default(0);
            $table->decimal('discount_amount', 15, 2)->default(0);
            $table->decimal('tax_amount', 15, 2)->default(0);
            $table->decimal('total_amount', 15, 2)->default(0);
            $table->string('status', 20)->default('draft'); // draft, sent, accepted, rejected, converted
            $table->foreignId('converted_to_order_id')->nullable()->constrained('sales_orders');
            $table->foreignId('created_by')->nullable();
            $table->timestamps();
        });

        Schema::create('quotation_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quotation_id')->constrained('quotations')->cascadeOnDelete();
            $table->foreignId('item_id')->constrained('items');
            $table->foreignId('color_id')->nullable()->constrained('colors');
            $table->foreignId('size_id')->nullable()->constrained('sizes');
            $table->foreignId('unit_id')->nullable()->constrained('units');
            $table->decimal('quantity', 15, 3)->default(0);
            $table->decimal('rate', 15, 2)->default(0);
            $table->decimal('amount', 15, 2)->default(0);
            $table->decimal('discount_pct', 5, 2)->default(0);
            $table->decimal('discount_amount', 15, 2)->default(0);
            $table->decimal('taxable_amount', 15, 2)->default(0);
            $table->decimal('tax_amount', 15, 2)->default(0);
            $table->decimal('total', 15, 2)->default(0);
            $table->timestamps();
        });

        // Despatch/Delivery Notes
        Schema::create('despatches', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('despatch_no', 50);
            $table->foreignId('sale_id')->nullable()->constrained('sales');
            $table->foreignId('sales_order_id')->nullable()->constrained('sales_orders');
            $table->foreignId('client_id')->constrained('clients');
            $table->string('vehicle_no', 20)->nullable();
            $table->string('transport', 100)->nullable();
            $table->string('eway_bill', 50)->nullable();
            $table->string('narration', 500)->nullable();
            $table->string('status', 20)->default('pending');
            $table->timestamps();
        });

        Schema::create('despatch_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('despatch_id')->constrained('despatches')->cascadeOnDelete();
            $table->foreignId('item_id')->constrained('items');
            $table->foreignId('color_id')->nullable()->constrained('colors');
            $table->foreignId('size_id')->nullable()->constrained('sizes');
            $table->decimal('quantity', 15, 3)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('despatch_items');
        Schema::dropIfExists('despatches');
        Schema::dropIfExists('quotation_items');
        Schema::dropIfExists('quotations');
        Schema::dropIfExists('purchase_order_items');
        Schema::dropIfExists('purchase_orders');
        Schema::dropIfExists('sales_order_items');
        Schema::dropIfExists('sales_orders');
    }
};
