<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ======================================
        // GENERAL SETTINGS TABLES (GoldApp pattern)
        // ======================================

        // Integer settings (counters, flags)
        Schema::create('generali', function (Blueprint $table) {
            $table->string('key', 50)->primary();
            $table->integer('value')->default(0);
            $table->string('description', 200)->nullable();
        });

        // Decimal settings (rates, percentages)
        Schema::create('generald', function (Blueprint $table) {
            $table->string('key', 50)->primary();
            $table->decimal('value', 15, 4)->default(0);
            $table->string('description', 200)->nullable();
        });

        // String settings (prefixes, company info)
        Schema::create('generals', function (Blueprint $table) {
            $table->string('key', 50)->primary();
            $table->string('value', 500)->nullable();
            $table->string('description', 200)->nullable();
        });

        // Rate change history
        Schema::create('rate_history', function (Blueprint $table) {
            $table->id();
            $table->string('rate_type', 30);
            $table->decimal('rate', 15, 4)->default(0);
            $table->date('date');
            $table->time('time')->nullable();
            $table->foreignId('created_by')->nullable();
            $table->timestamps();
            $table->index(['rate_type', 'date']);
        });

        // ======================================
        // ITEM CLASSIFICATION TABLES
        // ======================================

        // Item groups
        Schema::create('item_groups', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('name', 100);
            $table->string('regional_name', 100)->nullable();
            $table->string('item_type', 20)->nullable();
            $table->integer('position')->default(0);
            $table->boolean('show_in_stock_report')->default(true);
            $table->timestamps();
        });

        // Item sub groups
        Schema::create('item_sub_groups', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('name', 100);
            $table->foreignId('group_id')->nullable()->constrained('item_groups');
            $table->timestamps();
        });

        // Quality/Purity types
        Schema::create('purity_types', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('name', 50);
            $table->decimal('touch', 10, 4)->default(0);
            $table->timestamps();
        });

        // Stock types
        Schema::create('stock_types', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('name', 100);
            $table->boolean('is_default')->default(false);
            $table->boolean('compare')->default(false);
            $table->timestamps();
        });

        // Bill counters
        Schema::create('counters', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('name', 100);
            $table->integer('start_bill_no')->default(1);
            $table->integer('current_no')->default(0);
            $table->timestamps();
        });

        // ======================================
        // BILL PREFIX / SALES TYPE
        // ======================================

        Schema::create('bill_prefixes', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('name', 100);
            $table->decimal('tax_perc', 5, 2)->default(0);
            $table->string('form_no', 20)->nullable();
            // Sales prefix/counter
            $table->string('s_prefix', 10)->nullable();
            $table->integer('s_start_no')->default(1);
            // Sales return prefix/counter
            $table->string('sr_prefix', 10)->nullable();
            $table->integer('sr_start_no')->default(1);
            // Purchase prefix/counter
            $table->string('p_prefix', 10)->nullable();
            $table->integer('p_start_no')->default(1);
            // Purchase return prefix/counter
            $table->string('pr_prefix', 10)->nullable();
            $table->integer('pr_start_no')->default(1);
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        // ======================================
        // MC / WASTAGE TABLES
        // ======================================

        // Making charge table
        Schema::create('mc_table', function (Blueprint $table) {
            $table->id();
            $table->string('item_code', 20);
            $table->string('purity_code', 20)->nullable();
            $table->decimal('weight_from', 15, 3)->default(0);
            $table->decimal('weight_to', 15, 3)->default(0);
            $table->decimal('mc', 15, 2)->default(0);
            $table->decimal('mc_per_gm', 15, 2)->default(0);
            $table->decimal('mc_per_qty', 15, 2)->default(0);
            $table->decimal('va_perc', 5, 2)->default(0);
            $table->timestamps();
            $table->index(['item_code', 'purity_code']);
        });

        // Party-specific MC table
        Schema::create('party_mc_table', function (Blueprint $table) {
            $table->id();
            $table->string('party_code', 20);
            $table->string('item_code', 20);
            $table->string('model', 50)->nullable();
            $table->decimal('wastage', 10, 4)->default(0);
            $table->decimal('mc', 15, 2)->default(0);
            $table->decimal('mc_perc', 5, 2)->default(0);
            $table->decimal('mc_per_qty', 15, 2)->default(0);
            $table->decimal('touch', 10, 4)->default(0);
            $table->string('formula', 200)->nullable();
            $table->timestamps();
            $table->index(['party_code', 'item_code']);
        });

        // Wastage table
        Schema::create('wastage_table', function (Blueprint $table) {
            $table->id();
            $table->string('item_code', 20);
            $table->string('purity_code', 20)->nullable();
            $table->decimal('weight_from', 15, 3)->default(0);
            $table->decimal('weight_to', 15, 3)->default(0);
            $table->decimal('wastage', 10, 4)->default(0);
            $table->boolean('is_percentage')->default(false);
            $table->timestamps();
            $table->index(['item_code', 'purity_code']);
        });

        // ======================================
        // BARCODE SYSTEM
        // ======================================

        Schema::create('barcodes', function (Blueprint $table) {
            $table->id();
            $table->string('barcode_no', 50)->unique();
            $table->string('item_code', 20);
            $table->string('item_name', 200)->nullable();
            $table->string('purity_code', 20)->nullable();
            $table->string('stock_type', 20)->nullable();
            $table->string('counter_code', 20)->nullable();
            $table->decimal('gross_weight', 15, 3)->default(0);
            $table->decimal('stone_weight', 15, 3)->default(0);
            $table->decimal('stone_amount', 15, 2)->default(0);
            $table->decimal('net_weight', 15, 3)->default(0);
            $table->decimal('mc', 15, 2)->default(0);
            $table->decimal('wastage', 10, 4)->default(0);
            $table->decimal('touch', 10, 4)->default(0);
            $table->decimal('va_perc', 5, 2)->default(0);
            $table->decimal('rate', 15, 2)->default(0);
            $table->decimal('amount', 15, 2)->default(0);
            $table->foreignId('color_id')->nullable()->constrained('colors');
            $table->foreignId('size_id')->nullable()->constrained('sizes');
            $table->string('status', 20)->default('available');
            $table->string('sold_in_bill', 50)->nullable();
            $table->date('sold_date')->nullable();
            $table->foreignId('created_by')->nullable();
            $table->timestamps();
            $table->index('item_code');
            $table->index('status');
        });

        // ======================================
        // REPAIR MODULE
        // ======================================

        Schema::create('repair_complaints', function (Blueprint $table) {
            $table->id();
            $table->string('part', 100);
            $table->timestamps();
        });

        Schema::create('repairs', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('doc_no', 50);
            $table->string('slip_no', 50)->nullable();
            $table->foreignId('client_id')->constrained('clients');
            $table->text('complaint')->nullable();
            $table->date('expected_date')->nullable();
            $table->string('status', 20)->default('pending');
            $table->decimal('total_amount', 15, 2)->default(0);
            $table->decimal('paid_amount', 15, 2)->default(0);
            $table->foreignId('created_by')->nullable();
            $table->timestamps();
            $table->index(['date', 'doc_no']);
        });

        Schema::create('repair_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('repair_id')->constrained('repairs')->cascadeOnDelete();
            $table->string('part', 100)->nullable();
            $table->string('description', 500)->nullable();
            $table->decimal('weight', 15, 3)->default(0);
            $table->decimal('amount', 15, 2)->default(0);
            $table->timestamps();
        });

        // ======================================
        // REFINERY MODULE
        // ======================================

        Schema::create('refinery_entries', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('doc_no', 50);
            $table->foreignId('client_id')->constrained('clients');
            $table->text('narration')->nullable();
            $table->decimal('total_issued_weight', 15, 3)->default(0);
            $table->decimal('total_received_weight', 15, 3)->default(0);
            $table->decimal('loss_weight', 15, 3)->default(0);
            $table->string('status', 20)->default('pending');
            $table->foreignId('created_by')->nullable();
            $table->timestamps();
        });

        Schema::create('refinery_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('refinery_id')->constrained('refinery_entries')->cascadeOnDelete();
            $table->string('item_type', 50)->nullable();
            $table->decimal('weight', 15, 3)->default(0);
            $table->decimal('touch', 10, 4)->default(0);
            $table->decimal('pure_weight', 15, 3)->default(0);
            $table->timestamps();
        });

        // ======================================
        // ITEM ADJUSTMENTS / STOCK SUSPENSE
        // ======================================

        Schema::create('item_adjustments', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('doc_no', 50);
            $table->string('adj_type', 20)->default('single');
            $table->foreignId('from_item_id')->nullable()->constrained('items');
            $table->decimal('from_weight', 15, 3)->default(0);
            $table->decimal('from_qty', 15, 3)->default(0);
            $table->foreignId('to_item_id')->nullable()->constrained('items');
            $table->decimal('to_weight', 15, 3)->default(0);
            $table->decimal('to_qty', 15, 3)->default(0);
            $table->string('narration', 500)->nullable();
            $table->foreignId('created_by')->nullable();
            $table->timestamps();
        });

        Schema::create('stock_suspense', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('doc_no', 50);
            $table->foreignId('item_id')->constrained('items');
            $table->decimal('quantity', 15, 3)->default(0);
            $table->decimal('weight', 15, 3)->default(0);
            $table->string('description', 500)->nullable();
            $table->string('status', 20)->default('pending');
            $table->foreignId('created_by')->nullable();
            $table->timestamps();
        });

        // ======================================
        // STOCK VERIFICATION
        // ======================================

        Schema::create('stock_verifications', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('doc_no', 50);
            $table->foreignId('place_id')->nullable()->constrained('places');
            $table->string('status', 20)->default('draft');
            $table->text('remarks')->nullable();
            $table->foreignId('created_by')->nullable();
            $table->timestamps();
        });

        Schema::create('stock_verification_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('verification_id')->constrained('stock_verifications')->cascadeOnDelete();
            $table->foreignId('item_id')->constrained('items');
            $table->decimal('system_qty', 15, 3)->default(0);
            $table->decimal('physical_qty', 15, 3)->default(0);
            $table->decimal('difference', 15, 3)->default(0);
            $table->decimal('system_weight', 15, 3)->default(0);
            $table->decimal('physical_weight', 15, 3)->default(0);
            $table->decimal('weight_difference', 15, 3)->default(0);
            $table->string('remarks', 200)->nullable();
            $table->timestamps();
        });

        // ======================================
        // REORDER TABLE
        // ======================================

        Schema::create('reorder_levels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained('items');
            $table->string('model', 50)->nullable();
            $table->string('size', 20)->nullable();
            $table->decimal('weight_from', 15, 3)->default(0);
            $table->decimal('weight_to', 15, 3)->default(0);
            $table->integer('min_qty')->default(0);
            $table->integer('max_qty')->default(0);
            $table->timestamps();
        });

        // ======================================
        // OTHER ITEMS (non-main inventory)
        // ======================================

        Schema::create('other_items', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('name', 100);
            $table->string('group', 50)->nullable();
            $table->decimal('sale_rate', 15, 2)->default(0);
            $table->decimal('purchase_rate', 15, 2)->default(0);
            $table->decimal('cost', 15, 2)->default(0);
            $table->decimal('opening_cost', 15, 2)->default(0);
            $table->decimal('opening_stock', 15, 3)->default(0);
            $table->decimal('stock', 15, 3)->default(0);
            $table->boolean('keep_stock')->default(true);
            $table->timestamps();
        });

        Schema::create('other_item_transactions', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('doc_no', 50)->nullable();
            $table->string('type', 20); // sale, purchase, adjustment
            $table->foreignId('other_item_id')->constrained('other_items');
            $table->decimal('quantity', 15, 3)->default(0);
            $table->decimal('rate', 15, 2)->default(0);
            $table->decimal('amount', 15, 2)->default(0);
            $table->string('narration', 500)->nullable();
            $table->foreignId('created_by')->nullable();
            $table->timestamps();
        });

        // ======================================
        // DENOMINATION MASTER
        // ======================================

        Schema::create('denominations', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('name', 100);
            $table->decimal('cash_value', 15, 2)->default(0);
            $table->timestamps();
        });

        // ======================================
        // LOYALTY / POINT CARD
        // ======================================

        Schema::create('point_card_rules', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20);
            $table->string('item_subgroup', 20)->nullable();
            $table->string('point_based_on', 20)->default('amount');
            $table->decimal('value_for_1_point', 15, 2)->default(0);
            $table->decimal('value_per_point', 15, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('gift_table', function (Blueprint $table) {
            $table->id();
            $table->integer('points')->default(0);
            $table->string('particulars', 200);
            $table->timestamps();
        });

        Schema::create('client_points', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained('clients');
            $table->date('date');
            $table->string('ref_type', 50)->nullable();
            $table->unsignedBigInteger('ref_id')->nullable();
            $table->integer('points_earned')->default(0);
            $table->integer('points_redeemed')->default(0);
            $table->integer('balance')->default(0);
            $table->timestamps();
        });

        // ======================================
        // PDC (Post-Dated Cheque) TRACKING
        // ======================================

        if (!Schema::hasTable('pdc_entries')) {
            Schema::create('pdc_entries', function (Blueprint $table) {
                $table->id();
                $table->string('type', 10); // received, issued
                $table->date('date');
                $table->foreignId('client_id')->constrained('clients');
                $table->foreignId('account_id')->nullable()->constrained('accounts');
                $table->string('cheque_no', 50);
                $table->date('cheque_date');
                $table->string('bank_name', 100)->nullable();
                $table->decimal('amount', 15, 2)->default(0);
                $table->string('status', 20)->default('pending'); // pending, cleared, bounced, cancelled
                $table->date('cleared_date')->nullable();
                $table->string('narration', 500)->nullable();
                $table->foreignId('created_by')->nullable();
                $table->timestamps();
                $table->index(['type', 'status']);
                $table->index('cheque_date');
            });
        }

        // ======================================
        // SUSPENSE ENTRIES (Accounting)
        // ======================================

        Schema::create('suspense_entries', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('doc_no', 50);
            $table->foreignId('account_id')->constrained('accounts');
            $table->decimal('debit', 15, 2)->default(0);
            $table->decimal('credit', 15, 2)->default(0);
            $table->string('narration', 500)->nullable();
            $table->string('status', 20)->default('pending');
            $table->foreignId('created_by')->nullable();
            $table->timestamps();
        });

        // ======================================
        // BILLWISE RECEIPTS / PAYMENTS
        // ======================================

        Schema::create('billwise_entries', function (Blueprint $table) {
            $table->id();
            $table->string('type', 10); // receipt, payment
            $table->date('date');
            $table->foreignId('client_id')->constrained('clients');
            $table->string('receipt_no', 50)->nullable();
            $table->decimal('total_amount', 15, 2)->default(0);
            $table->string('payment_mode', 20)->default('cash');
            $table->foreignId('account_id')->nullable()->constrained('accounts');
            $table->string('cheque_no', 50)->nullable();
            $table->date('cheque_date')->nullable();
            $table->string('narration', 500)->nullable();
            $table->foreignId('created_by')->nullable();
            $table->timestamps();
        });

        Schema::create('billwise_allocations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('billwise_entry_id')->constrained('billwise_entries')->cascadeOnDelete();
            $table->string('bill_type', 20); // sale, purchase
            $table->string('bill_no', 50);
            $table->date('bill_date');
            $table->decimal('bill_amount', 15, 2)->default(0);
            $table->decimal('pending_amount', 15, 2)->default(0);
            $table->decimal('allocated_amount', 15, 2)->default(0);
            $table->timestamps();
        });

        // ======================================
        // AMOUNT/WEIGHT TRANSFER
        // ======================================

        Schema::create('account_transfers', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('doc_no', 50);
            $table->string('transfer_type', 20)->default('amount'); // amount, weight
            $table->foreignId('from_account_id')->constrained('accounts');
            $table->foreignId('to_account_id')->constrained('accounts');
            $table->decimal('amount', 15, 2)->default(0);
            $table->decimal('weight', 15, 3)->default(0);
            $table->string('narration', 500)->nullable();
            $table->foreignId('created_by')->nullable();
            $table->timestamps();
        });

        // ======================================
        // RATE DIFFERENCE ADJUSTMENT
        // ======================================

        Schema::create('rate_diff_adjustments', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('doc_no', 50);
            $table->foreignId('client_id')->constrained('clients');
            $table->string('bill_no', 50)->nullable();
            $table->decimal('old_rate', 15, 2)->default(0);
            $table->decimal('new_rate', 15, 2)->default(0);
            $table->decimal('quantity', 15, 3)->default(0);
            $table->decimal('difference_amount', 15, 2)->default(0);
            $table->string('narration', 500)->nullable();
            $table->foreignId('created_by')->nullable();
            $table->timestamps();
        });

        // ======================================
        // ORDER MANAGEMENT EXTRAS
        // ======================================

        // Add missing columns to existing sales_orders if table exists
        if (Schema::hasTable('sales_orders')) {
            Schema::table('sales_orders', function (Blueprint $table) {
                if (!Schema::hasColumn('sales_orders', 'blocked')) {
                    $table->boolean('blocked')->default(false)->after('status');
                }
                if (!Schema::hasColumn('sales_orders', 'cancelled_at')) {
                    $table->timestamp('cancelled_at')->nullable()->after('blocked');
                }
                if (!Schema::hasColumn('sales_orders', 'cancel_reason')) {
                    $table->string('cancel_reason', 500)->nullable()->after('cancelled_at');
                }
                if (!Schema::hasColumn('sales_orders', 'rate_fixed')) {
                    $table->boolean('rate_fixed')->default(false)->after('cancel_reason');
                }
                if (!Schema::hasColumn('sales_orders', 'rate_fixed_at')) {
                    $table->timestamp('rate_fixed_at')->nullable()->after('rate_fixed');
                }
                if (!Schema::hasColumn('sales_orders', 'advance_amount')) {
                    $table->decimal('advance_amount', 15, 2)->default(0)->after('rate_fixed_at');
                }
            });
        }

        // Order advance payments
        Schema::create('order_advances', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->foreignId('sales_order_id')->constrained('sales_orders');
            $table->decimal('amount', 15, 2)->default(0);
            $table->string('payment_mode', 20)->default('cash');
            $table->foreignId('account_id')->nullable()->constrained('accounts');
            $table->string('receipt_no', 50)->nullable();
            $table->string('narration', 500)->nullable();
            $table->foreignId('created_by')->nullable();
            $table->timestamps();
        });

        // ======================================
        // CUSTOMER CAMPAIGN (CRM)
        // ======================================

        Schema::create('campaigns', function (Blueprint $table) {
            $table->id();
            $table->string('name', 200);
            $table->text('description')->nullable();
            $table->string('type', 20)->default('sms'); // sms, whatsapp, email
            $table->text('message')->nullable();
            $table->date('scheduled_date')->nullable();
            $table->string('status', 20)->default('draft');
            $table->integer('sent_count')->default(0);
            $table->foreignId('created_by')->nullable();
            $table->timestamps();
        });

        Schema::create('campaign_recipients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campaign_id')->constrained('campaigns')->cascadeOnDelete();
            $table->foreignId('client_id')->constrained('clients');
            $table->string('status', 20)->default('pending');
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
        });

        // ======================================
        // EXPENSE VOUCHER (separate from expenses)
        // ======================================

        Schema::create('expense_vouchers', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('voucher_no', 50);
            $table->foreignId('account_id')->constrained('accounts');
            $table->foreignId('paid_from_account_id')->constrained('accounts');
            $table->decimal('amount', 15, 2)->default(0);
            $table->string('payment_mode', 20)->default('cash');
            $table->string('narration', 500)->nullable();
            $table->foreignId('created_by')->nullable();
            $table->timestamps();
        });

        // ======================================
        // GROUP AMOUNT ALLOCATION
        // ======================================

        Schema::create('group_allocations', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('doc_no', 50);
            $table->foreignId('group_id')->constrained('account_groups');
            $table->decimal('total_amount', 15, 2)->default(0);
            $table->string('narration', 500)->nullable();
            $table->foreignId('created_by')->nullable();
            $table->timestamps();
        });

        Schema::create('group_allocation_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('allocation_id')->constrained('group_allocations')->cascadeOnDelete();
            $table->foreignId('account_id')->constrained('accounts');
            $table->decimal('amount', 15, 2)->default(0);
            $table->timestamps();
        });

        // ======================================
        // STAFF EXTRAS
        // ======================================

        if (Schema::hasTable('staff')) {
            Schema::table('staff', function (Blueprint $table) {
                if (!Schema::hasColumn('staff', 'bank_name')) {
                    $table->string('bank_name', 100)->nullable();
                }
                if (!Schema::hasColumn('staff', 'bank_account')) {
                    $table->string('bank_account', 50)->nullable();
                }
                if (!Schema::hasColumn('staff', 'bank_ifsc')) {
                    $table->string('bank_ifsc', 20)->nullable();
                }
                if (!Schema::hasColumn('staff', 'pf_no')) {
                    $table->string('pf_no', 50)->nullable();
                }
                if (!Schema::hasColumn('staff', 'esi_no')) {
                    $table->string('esi_no', 50)->nullable();
                }
            });
        }

        // Staff weight transactions
        Schema::create('staff_weight_transactions', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->foreignId('staff_id')->constrained('staff');
            $table->string('type', 20); // issued, received
            $table->decimal('weight', 15, 3)->default(0);
            $table->string('item_description', 200)->nullable();
            $table->string('narration', 500)->nullable();
            $table->foreignId('created_by')->nullable();
            $table->timestamps();
        });

        // ======================================
        // ALTER EXISTING TABLES - Add missing columns
        // ======================================

        // Items table - add group/subgroup/weight fields
        Schema::table('items', function (Blueprint $table) {
            if (!Schema::hasColumn('items', 'group_id')) {
                $table->foreignId('group_id')->nullable()->after('category_id');
            }
            if (!Schema::hasColumn('items', 'sub_group_id')) {
                $table->foreignId('sub_group_id')->nullable()->after('group_id');
            }
            if (!Schema::hasColumn('items', 'purity_type_id')) {
                $table->foreignId('purity_type_id')->nullable()->after('sub_group_id');
            }
            if (!Schema::hasColumn('items', 'stock_type_id')) {
                $table->foreignId('stock_type_id')->nullable()->after('purity_type_id');
            }
            if (!Schema::hasColumn('items', 'regional_name')) {
                $table->string('regional_name', 200)->nullable()->after('alias');
            }
            if (!Schema::hasColumn('items', 'item_type')) {
                $table->string('item_type', 20)->nullable()->after('regional_name');
            }
            if (!Schema::hasColumn('items', 'touch')) {
                $table->decimal('touch', 10, 4)->default(0)->after('item_type');
            }
            if (!Schema::hasColumn('items', 'wastage')) {
                $table->decimal('wastage', 10, 4)->default(0)->after('touch');
            }
            if (!Schema::hasColumn('items', 'making_charge')) {
                $table->decimal('making_charge', 15, 2)->default(0)->after('wastage');
            }
            if (!Schema::hasColumn('items', 'va_percent')) {
                $table->decimal('va_percent', 5, 2)->default(0)->after('making_charge');
            }
            if (!Schema::hasColumn('items', 'weight')) {
                $table->decimal('weight', 15, 3)->default(0)->after('va_percent');
            }
            if (!Schema::hasColumn('items', 'stone_weight')) {
                $table->decimal('stone_weight', 15, 3)->default(0)->after('weight');
            }
            if (!Schema::hasColumn('items', 'stone_amount')) {
                $table->decimal('stone_amount', 15, 2)->default(0)->after('stone_weight');
            }
            if (!Schema::hasColumn('items', 'is_weight_based')) {
                $table->boolean('is_weight_based')->default(false)->after('stone_amount');
            }
            if (!Schema::hasColumn('items', 'barcode_required')) {
                $table->boolean('barcode_required')->default(false)->after('is_weight_based');
            }
        });

        // Sales table - add rate/exchange fields
        Schema::table('sales', function (Blueprint $table) {
            if (!Schema::hasColumn('sales', 'gold_rate')) {
                $table->decimal('gold_rate', 15, 2)->default(0)->after('net_amount');
            }
            if (!Schema::hasColumn('sales', 'silver_rate')) {
                $table->decimal('silver_rate', 15, 2)->default(0)->after('gold_rate');
            }
            if (!Schema::hasColumn('sales', 'exchange_amount')) {
                $table->decimal('exchange_amount', 15, 2)->default(0)->after('silver_rate');
            }
            if (!Schema::hasColumn('sales', 'exchange_weight')) {
                $table->decimal('exchange_weight', 15, 3)->default(0)->after('exchange_amount');
            }
            if (!Schema::hasColumn('sales', 'hmc_amount')) {
                $table->decimal('hmc_amount', 15, 2)->default(0)->after('exchange_weight');
            }
            if (!Schema::hasColumn('sales', 'others_amount')) {
                $table->decimal('others_amount', 15, 2)->default(0)->after('hmc_amount');
            }
            if (!Schema::hasColumn('sales', 'bill_prefix_id')) {
                $table->foreignId('bill_prefix_id')->nullable()->after('others_amount');
            }
        });

        // Sale items - add weight-based fields
        Schema::table('sale_items', function (Blueprint $table) {
            if (!Schema::hasColumn('sale_items', 'gross_weight')) {
                $table->decimal('gross_weight', 15, 3)->default(0)->after('total');
            }
            if (!Schema::hasColumn('sale_items', 'stone_weight')) {
                $table->decimal('stone_weight', 15, 3)->default(0)->after('gross_weight');
            }
            if (!Schema::hasColumn('sale_items', 'stone_amount')) {
                $table->decimal('stone_amount', 15, 2)->default(0)->after('stone_weight');
            }
            if (!Schema::hasColumn('sale_items', 'net_weight')) {
                $table->decimal('net_weight', 15, 3)->default(0)->after('stone_amount');
            }
            if (!Schema::hasColumn('sale_items', 'touch')) {
                $table->decimal('touch', 10, 4)->default(0)->after('net_weight');
            }
            if (!Schema::hasColumn('sale_items', 'wastage_rate')) {
                $table->decimal('wastage_rate', 10, 4)->default(0)->after('touch');
            }
            if (!Schema::hasColumn('sale_items', 'wastage_weight')) {
                $table->decimal('wastage_weight', 15, 3)->default(0)->after('wastage_rate');
            }
            if (!Schema::hasColumn('sale_items', 'less_percent')) {
                $table->decimal('less_percent', 5, 2)->default(0)->after('wastage_weight');
            }
            if (!Schema::hasColumn('sale_items', 'less_weight')) {
                $table->decimal('less_weight', 15, 3)->default(0)->after('less_percent');
            }
            if (!Schema::hasColumn('sale_items', 'mc_amount')) {
                $table->decimal('mc_amount', 15, 2)->default(0)->after('less_weight');
            }
            if (!Schema::hasColumn('sale_items', 'va_percent')) {
                $table->decimal('va_percent', 5, 2)->default(0)->after('mc_amount');
            }
            if (!Schema::hasColumn('sale_items', 'is_weight_based')) {
                $table->boolean('is_weight_based')->default(false)->after('va_percent');
            }
            if (!Schema::hasColumn('sale_items', 'barcode_no')) {
                $table->string('barcode_no', 50)->nullable()->after('is_weight_based');
            }
        });

        // Purchases table - add rate fields
        Schema::table('purchases', function (Blueprint $table) {
            if (!Schema::hasColumn('purchases', 'gold_rate')) {
                $table->decimal('gold_rate', 15, 2)->default(0)->after('net_amount');
            }
            if (!Schema::hasColumn('purchases', 'silver_rate')) {
                $table->decimal('silver_rate', 15, 2)->default(0)->after('gold_rate');
            }
            if (!Schema::hasColumn('purchases', 'others_amount')) {
                $table->decimal('others_amount', 15, 2)->default(0)->after('silver_rate');
            }
            if (!Schema::hasColumn('purchases', 'tcs_perc')) {
                $table->decimal('tcs_perc', 5, 2)->default(0)->after('others_amount');
            }
            if (!Schema::hasColumn('purchases', 'bill_prefix_id')) {
                $table->foreignId('bill_prefix_id')->nullable()->after('tcs_perc');
            }
        });

        // Purchase items - add weight fields
        Schema::table('purchase_items', function (Blueprint $table) {
            if (!Schema::hasColumn('purchase_items', 'gross_weight')) {
                $table->decimal('gross_weight', 15, 3)->default(0)->after('total');
            }
            if (!Schema::hasColumn('purchase_items', 'stone_weight')) {
                $table->decimal('stone_weight', 15, 3)->default(0)->after('gross_weight');
            }
            if (!Schema::hasColumn('purchase_items', 'stone_price')) {
                $table->decimal('stone_price', 15, 2)->default(0)->after('stone_weight');
            }
            if (!Schema::hasColumn('purchase_items', 'net_weight')) {
                $table->decimal('net_weight', 15, 3)->default(0)->after('stone_price');
            }
            if (!Schema::hasColumn('purchase_items', 'touch')) {
                $table->decimal('touch', 10, 4)->default(0)->after('net_weight');
            }
            if (!Schema::hasColumn('purchase_items', 'less_percent')) {
                $table->decimal('less_percent', 5, 2)->default(0)->after('touch');
            }
            if (!Schema::hasColumn('purchase_items', 'less_weight')) {
                $table->decimal('less_weight', 15, 3)->default(0)->after('less_percent');
            }
            if (!Schema::hasColumn('purchase_items', 'mud_weight')) {
                $table->decimal('mud_weight', 15, 3)->default(0)->after('less_weight');
            }
            if (!Schema::hasColumn('purchase_items', 'mc_amount')) {
                $table->decimal('mc_amount', 15, 2)->default(0)->after('mud_weight');
            }
            if (!Schema::hasColumn('purchase_items', 'is_weight_based')) {
                $table->boolean('is_weight_based')->default(false)->after('mc_amount');
            }
            if (!Schema::hasColumn('purchase_items', 'barcode_no')) {
                $table->string('barcode_no', 50)->nullable()->after('is_weight_based');
            }
        });

        // Item stocks - add weight tracking
        Schema::table('item_stocks', function (Blueprint $table) {
            if (!Schema::hasColumn('item_stocks', 'weight')) {
                $table->decimal('weight', 15, 3)->default(0)->after('value');
            }
            if (!Schema::hasColumn('item_stocks', 'stone_weight')) {
                $table->decimal('stone_weight', 15, 3)->default(0)->after('weight');
            }
        });

        // Clients table - add opening/closing balance
        Schema::table('clients', function (Blueprint $table) {
            if (!Schema::hasColumn('clients', 'client_type')) {
                $table->string('client_type', 10)->nullable()->after('type');
            }
            if (!Schema::hasColumn('clients', 'opening_balance')) {
                $table->decimal('opening_balance', 15, 2)->default(0)->after('client_type');
            }
            if (!Schema::hasColumn('clients', 'current_balance')) {
                $table->decimal('current_balance', 15, 2)->default(0)->after('opening_balance');
            }
        });

        // Salesmen table - add extra fields
        Schema::table('salesmen', function (Blueprint $table) {
            if (!Schema::hasColumn('salesmen', 'code')) {
                $table->string('code', 20)->nullable()->after('id');
            }
            if (!Schema::hasColumn('salesmen', 'total_sale')) {
                $table->decimal('total_sale', 15, 2)->default(0)->after('commission_pct');
            }
            if (!Schema::hasColumn('salesmen', 'category')) {
                $table->string('category', 20)->nullable()->after('total_sale');
            }
            if (!Schema::hasColumn('salesmen', 'account_id')) {
                $table->foreignId('account_id')->nullable()->after('category');
            }
        });
    }

    public function down(): void
    {
        // Drop columns from existing tables
        $alterations = [
            'salesmen' => ['code', 'total_sale', 'category', 'account_id'],
            'clients' => ['client_type', 'opening_balance', 'current_balance'],
            'item_stocks' => ['weight', 'stone_weight'],
            'purchase_items' => ['gross_weight', 'stone_weight', 'stone_price', 'net_weight', 'touch', 'less_percent', 'less_weight', 'mud_weight', 'mc_amount', 'is_weight_based', 'barcode_no'],
            'purchases' => ['gold_rate', 'silver_rate', 'others_amount', 'tcs_perc', 'bill_prefix_id'],
            'sale_items' => ['gross_weight', 'stone_weight', 'stone_amount', 'net_weight', 'touch', 'wastage_rate', 'wastage_weight', 'less_percent', 'less_weight', 'mc_amount', 'va_percent', 'is_weight_based', 'barcode_no'],
            'sales' => ['gold_rate', 'silver_rate', 'exchange_amount', 'exchange_weight', 'hmc_amount', 'others_amount', 'bill_prefix_id'],
            'items' => ['group_id', 'sub_group_id', 'purity_type_id', 'stock_type_id', 'regional_name', 'item_type', 'touch', 'wastage', 'making_charge', 'va_percent', 'weight', 'stone_weight', 'stone_amount', 'is_weight_based', 'barcode_required'],
        ];

        foreach ($alterations as $tableName => $columns) {
            if (Schema::hasTable($tableName)) {
                Schema::table($tableName, function (Blueprint $table) use ($columns) {
                    foreach ($columns as $col) {
                        if (Schema::hasColumn($table->getTable(), $col)) {
                            $table->dropColumn($col);
                        }
                    }
                });
            }
        }

        if (Schema::hasTable('sales_orders')) {
            Schema::table('sales_orders', function (Blueprint $table) {
                $cols = ['blocked', 'cancelled_at', 'cancel_reason', 'rate_fixed', 'rate_fixed_at', 'advance_amount'];
                foreach ($cols as $col) {
                    if (Schema::hasColumn('sales_orders', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }

        if (Schema::hasTable('staff')) {
            Schema::table('staff', function (Blueprint $table) {
                $cols = ['bank_name', 'bank_account', 'bank_ifsc', 'pf_no', 'esi_no'];
                foreach ($cols as $col) {
                    if (Schema::hasColumn('staff', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }

        // Drop new tables in reverse order
        $tables = [
            'staff_weight_transactions',
            'group_allocation_items', 'group_allocations',
            'expense_vouchers',
            'campaign_recipients', 'campaigns',
            'order_advances',
            'rate_diff_adjustments',
            'account_transfers',
            'billwise_allocations', 'billwise_entries',
            'suspense_entries',
            'pdc_entries',
            'client_points', 'gift_table', 'point_card_rules',
            'denominations',
            'other_item_transactions', 'other_items',
            'reorder_levels',
            'stock_verification_items', 'stock_verifications',
            'stock_suspense',
            'item_adjustments',
            'refinery_items', 'refinery_entries',
            'repair_items', 'repairs', 'repair_complaints',
            'barcodes',
            'wastage_table', 'party_mc_table', 'mc_table',
            'bill_prefixes',
            'counters',
            'stock_types', 'purity_types',
            'item_sub_groups', 'item_groups',
            'rate_history',
            'generals', 'generald', 'generali',
        ];

        foreach ($tables as $t) {
            Schema::dropIfExists($t);
        }
    }
};
