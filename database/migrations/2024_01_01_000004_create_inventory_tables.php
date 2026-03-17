<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Main Categories
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->foreignId('parent_id')->nullable()->constrained('categories');
            $table->integer('level')->default(0); // 0=main, 1=sub
            $table->timestamps();
        });

        // Items
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();
            $table->string('name', 200);
            $table->string('alias', 100)->nullable();
            $table->string('description', 500)->nullable();
            $table->foreignId('category_id')->nullable()->constrained('categories');
            $table->foreignId('unit_id')->nullable()->constrained('units');
            $table->foreignId('section_id')->nullable()->constrained('sections');
            $table->foreignId('tax_group_id')->nullable()->constrained('tax_groups');
            $table->string('hsn_code', 20)->nullable();
            $table->decimal('mrp', 15, 2)->default(0);
            $table->decimal('retail_rate', 15, 2)->default(0);
            $table->decimal('wholesale_rate', 15, 2)->default(0);
            $table->decimal('special_rate', 15, 2)->default(0);
            $table->decimal('purchase_rate', 15, 2)->default(0);
            $table->decimal('min_stock', 15, 3)->default(0);
            $table->decimal('max_stock', 15, 3)->default(0);
            $table->decimal('reorder_level', 15, 3)->default(0);
            $table->boolean('track_color')->default(false);
            $table->boolean('track_size')->default(false);
            $table->boolean('active')->default(true);
            $table->decimal('discount_pct', 5, 2)->default(0);
            $table->decimal('opening_stock', 15, 3)->default(0);
            $table->decimal('opening_value', 15, 2)->default(0);
            $table->timestamps();

            $table->index('code');
            $table->index('name');
        });

        // Item Stock (per place/color/size)
        Schema::create('item_stocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained('items')->cascadeOnDelete();
            $table->foreignId('place_id')->nullable()->constrained('places');
            $table->foreignId('color_id')->nullable()->constrained('colors');
            $table->foreignId('size_id')->nullable()->constrained('sizes');
            $table->decimal('quantity', 15, 3)->default(0);
            $table->decimal('value', 15, 2)->default(0);
            $table->timestamps();

            $table->unique(['item_id', 'place_id', 'color_id', 'size_id'], 'item_stock_unique');
        });

        // Item Rates (per rate type)
        Schema::create('item_rates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained('items')->cascadeOnDelete();
            $table->foreignId('rate_type_id')->constrained('rate_types');
            $table->foreignId('color_id')->nullable()->constrained('colors');
            $table->foreignId('size_id')->nullable()->constrained('sizes');
            $table->decimal('rate', 15, 2)->default(0);
            $table->timestamps();
        });

        // Item Unit Conversions (item-specific)
        Schema::create('item_unit_conversions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained('items')->cascadeOnDelete();
            $table->foreignId('from_unit_id')->constrained('units');
            $table->foreignId('to_unit_id')->constrained('units');
            $table->decimal('factor', 15, 6)->default(1);
            $table->timestamps();
        });

        // Stock Adjustments
        Schema::create('stock_adjustments', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('reference', 50)->nullable();
            $table->foreignId('item_id')->constrained('items');
            $table->foreignId('place_id')->nullable()->constrained('places');
            $table->foreignId('color_id')->nullable()->constrained('colors');
            $table->foreignId('size_id')->nullable()->constrained('sizes');
            $table->decimal('qty_before', 15, 3)->default(0);
            $table->decimal('qty_after', 15, 3)->default(0);
            $table->decimal('difference', 15, 3)->default(0);
            $table->string('reason', 500)->nullable();
            $table->foreignId('created_by')->nullable();
            $table->timestamps();
        });

        // Stock Transfers
        Schema::create('transfers', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('transfer_no', 50);
            $table->foreignId('from_place_id')->constrained('places');
            $table->foreignId('to_place_id')->constrained('places');
            $table->string('narration', 500)->nullable();
            $table->string('status', 20)->default('completed');
            $table->foreignId('created_by')->nullable();
            $table->timestamps();
        });

        Schema::create('transfer_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transfer_id')->constrained('transfers')->cascadeOnDelete();
            $table->foreignId('item_id')->constrained('items');
            $table->foreignId('color_id')->nullable()->constrained('colors');
            $table->foreignId('size_id')->nullable()->constrained('sizes');
            $table->decimal('quantity', 15, 3)->default(0);
            $table->decimal('rate', 15, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transfer_items');
        Schema::dropIfExists('transfers');
        Schema::dropIfExists('stock_adjustments');
        Schema::dropIfExists('item_unit_conversions');
        Schema::dropIfExists('item_rates');
        Schema::dropIfExists('item_stocks');
        Schema::dropIfExists('items');
        Schema::dropIfExists('categories');
    }
};
