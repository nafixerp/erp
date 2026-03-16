<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Bank Reconciliation
        Schema::create('bank_reconciliations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('account_id')->constrained('accounts');
            $table->date('statement_date');
            $table->decimal('statement_balance', 15, 2)->default(0);
            $table->decimal('book_balance', 15, 2)->default(0);
            $table->decimal('difference', 15, 2)->default(0);
            $table->string('status', 20)->default('draft'); // draft, completed
            $table->foreignId('created_by')->nullable();
            $table->timestamps();
        });

        Schema::create('bank_reconciliation_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reconciliation_id')->constrained('bank_reconciliations')->cascadeOnDelete();
            $table->foreignId('journal_entry_id')->constrained('journal_entries');
            $table->boolean('is_reconciled')->default(false);
            $table->date('clearance_date')->nullable();
            $table->timestamps();
        });

        // Expenses
        Schema::create('expense_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->foreignId('account_id')->nullable()->constrained('accounts');
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('expense_no', 50);
            $table->foreignId('category_id')->nullable()->constrained('expense_categories');
            $table->foreignId('account_id')->nullable()->constrained('accounts'); // paid from
            $table->string('paid_to', 200)->nullable();
            $table->decimal('amount', 15, 2)->default(0);
            $table->decimal('tax_amount', 15, 2)->default(0);
            $table->decimal('total_amount', 15, 2)->default(0);
            $table->string('payment_mode', 20)->default('cash');
            $table->string('reference', 100)->nullable();
            $table->text('description')->nullable();
            $table->string('receipt_path', 500)->nullable();
            $table->string('status', 20)->default('approved');
            $table->foreignId('approved_by')->nullable();
            $table->foreignId('created_by')->nullable();
            $table->timestamps();
        });

        // Budgets
        Schema::create('budgets', function (Blueprint $table) {
            $table->id();
            $table->string('name', 200);
            $table->foreignId('financial_year_id')->nullable()->constrained('financial_years');
            $table->date('start_date');
            $table->date('end_date');
            $table->string('status', 20)->default('active');
            $table->timestamps();
        });

        Schema::create('budget_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('budget_id')->constrained('budgets')->cascadeOnDelete();
            $table->foreignId('account_id')->constrained('accounts');
            $table->decimal('jan', 15, 2)->default(0);
            $table->decimal('feb', 15, 2)->default(0);
            $table->decimal('mar', 15, 2)->default(0);
            $table->decimal('apr', 15, 2)->default(0);
            $table->decimal('may', 15, 2)->default(0);
            $table->decimal('jun', 15, 2)->default(0);
            $table->decimal('jul', 15, 2)->default(0);
            $table->decimal('aug', 15, 2)->default(0);
            $table->decimal('sep', 15, 2)->default(0);
            $table->decimal('oct', 15, 2)->default(0);
            $table->decimal('nov', 15, 2)->default(0);
            $table->decimal('dec_amt', 15, 2)->default(0);
            $table->decimal('total', 15, 2)->default(0);
            $table->timestamps();
        });

        // Payroll
        Schema::create('payroll_components', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('type', 20); // earning, deduction
            $table->boolean('is_fixed')->default(true);
            $table->decimal('default_amount', 15, 2)->default(0);
            $table->decimal('percentage', 5, 2)->default(0);
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('payroll', function (Blueprint $table) {
            $table->id();
            $table->string('payroll_no', 50);
            $table->integer('month');
            $table->integer('year');
            $table->foreignId('staff_id')->constrained('staff');
            $table->decimal('basic_salary', 15, 2)->default(0);
            $table->decimal('total_earnings', 15, 2)->default(0);
            $table->decimal('total_deductions', 15, 2)->default(0);
            $table->decimal('net_salary', 15, 2)->default(0);
            $table->integer('working_days')->default(0);
            $table->integer('present_days')->default(0);
            $table->integer('leave_days')->default(0);
            $table->string('payment_mode', 20)->default('bank');
            $table->string('status', 20)->default('draft'); // draft, approved, paid
            $table->date('paid_date')->nullable();
            $table->foreignId('created_by')->nullable();
            $table->timestamps();
        });

        Schema::create('payroll_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payroll_id')->constrained('payroll')->cascadeOnDelete();
            $table->foreignId('component_id')->constrained('payroll_components');
            $table->string('type', 20); // earning, deduction
            $table->decimal('amount', 15, 2)->default(0);
            $table->timestamps();
        });

        // Activity Log (advanced)
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users');
            $table->string('module', 50);
            $table->string('action', 50);
            $table->string('model_type', 100)->nullable();
            $table->unsignedBigInteger('model_id')->nullable();
            $table->string('description', 500)->nullable();
            $table->json('properties')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 500)->nullable();
            $table->timestamps();

            $table->index(['model_type', 'model_id']);
        });

        // Notifications
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users');
            $table->string('type', 50);
            $table->string('title', 200);
            $table->text('message')->nullable();
            $table->string('link', 500)->nullable();
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });

        // Discount Tables
        Schema::create('discount_slabs', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->decimal('from_amount', 15, 2)->default(0);
            $table->decimal('to_amount', 15, 2)->default(0);
            $table->decimal('discount_pct', 5, 2)->default(0);
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        // Currency
        Schema::create('currencies', function (Blueprint $table) {
            $table->id();
            $table->string('code', 5);
            $table->string('name', 50);
            $table->string('symbol', 5);
            $table->decimal('exchange_rate', 15, 6)->default(1);
            $table->boolean('is_base')->default(false);
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        // Document attachments
        Schema::create('attachments', function (Blueprint $table) {
            $table->id();
            $table->string('attachable_type', 100);
            $table->unsignedBigInteger('attachable_id');
            $table->string('filename', 255);
            $table->string('path', 500);
            $table->string('mime_type', 100)->nullable();
            $table->unsignedBigInteger('size')->default(0);
            $table->foreignId('uploaded_by')->nullable();
            $table->timestamps();

            $table->index(['attachable_type', 'attachable_id']);
        });

        // Recurring invoices
        Schema::create('recurring_invoices', function (Blueprint $table) {
            $table->id();
            $table->string('type', 20); // sale, purchase
            $table->foreignId('client_id')->constrained('clients');
            $table->string('frequency', 20); // weekly, monthly, quarterly, yearly
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->date('next_date')->nullable();
            $table->decimal('amount', 15, 2)->default(0);
            $table->json('template_data')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('generated_count')->default(0);
            $table->timestamps();
        });

        // Warehouses / Bin Locations
        Schema::create('warehouse_bins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('place_id')->constrained('places');
            $table->string('zone', 20)->nullable();
            $table->string('rack', 20)->nullable();
            $table->string('shelf', 20)->nullable();
            $table->string('bin', 20)->nullable();
            $table->string('full_code', 50)->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        // Batch / Serial tracking
        Schema::create('item_batches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained('items');
            $table->string('batch_no', 50);
            $table->string('serial_no', 50)->nullable();
            $table->date('manufacture_date')->nullable();
            $table->date('expiry_date')->nullable();
            $table->decimal('quantity', 15, 3)->default(0);
            $table->decimal('cost_price', 15, 2)->default(0);
            $table->foreignId('place_id')->nullable()->constrained('places');
            $table->timestamps();
        });

        // Price Lists
        Schema::create('price_lists', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->date('effective_from');
            $table->date('effective_to')->nullable();
            $table->decimal('markup_pct', 5, 2)->default(0);
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('price_list_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('price_list_id')->constrained('price_lists')->cascadeOnDelete();
            $table->foreignId('item_id')->constrained('items');
            $table->decimal('rate', 15, 2)->default(0);
            $table->decimal('min_qty', 15, 3)->default(0);
            $table->timestamps();
        });

        // Delivery Challans
        Schema::create('delivery_challans', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('challan_no', 50);
            $table->foreignId('client_id')->constrained('clients');
            $table->foreignId('place_id')->nullable()->constrained('places');
            $table->string('vehicle_no', 20)->nullable();
            $table->string('transport', 100)->nullable();
            $table->string('narration', 500)->nullable();
            $table->string('status', 20)->default('pending'); // pending, invoiced, cancelled
            $table->foreignId('sale_id')->nullable()->constrained('sales');
            $table->foreignId('created_by')->nullable();
            $table->timestamps();
        });

        Schema::create('delivery_challan_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('delivery_challan_id')->constrained('delivery_challans')->cascadeOnDelete();
            $table->foreignId('item_id')->constrained('items');
            $table->foreignId('color_id')->nullable()->constrained('colors');
            $table->foreignId('size_id')->nullable()->constrained('sizes');
            $table->decimal('quantity', 15, 3)->default(0);
            $table->decimal('rate', 15, 2)->default(0);
            $table->timestamps();
        });

        // Tasks / Project Management
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('name', 200);
            $table->text('description')->nullable();
            $table->foreignId('client_id')->nullable()->constrained('clients');
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->decimal('budget', 15, 2)->default(0);
            $table->decimal('cost', 15, 2)->default(0);
            $table->string('status', 20)->default('active');
            $table->foreignId('manager_id')->nullable()->constrained('staff');
            $table->timestamps();
        });

        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->nullable()->constrained('projects')->cascadeOnDelete();
            $table->string('title', 200);
            $table->text('description')->nullable();
            $table->foreignId('assigned_to')->nullable()->constrained('staff');
            $table->string('priority', 20)->default('medium');
            $table->string('status', 20)->default('pending');
            $table->date('due_date')->nullable();
            $table->date('completed_date')->nullable();
            $table->timestamps();
        });

        // Custom Fields
        Schema::create('custom_fields', function (Blueprint $table) {
            $table->id();
            $table->string('module', 50); // client, item, sale, purchase
            $table->string('field_name', 100);
            $table->string('field_label', 100);
            $table->string('field_type', 20); // text, number, date, select, textarea
            $table->text('options')->nullable(); // JSON for select options
            $table->boolean('is_required')->default(false);
            $table->integer('sort_order')->default(0);
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('custom_field_values', function (Blueprint $table) {
            $table->id();
            $table->foreignId('custom_field_id')->constrained('custom_fields')->cascadeOnDelete();
            $table->string('model_type', 100);
            $table->unsignedBigInteger('model_id');
            $table->text('value')->nullable();
            $table->timestamps();

            $table->index(['model_type', 'model_id']);
        });

        // Email Templates
        Schema::create('email_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('subject', 200);
            $table->text('body');
            $table->string('module', 50)->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        // Number Series
        Schema::create('number_series', function (Blueprint $table) {
            $table->id();
            $table->string('module', 50)->unique();
            $table->string('prefix', 20)->nullable();
            $table->string('suffix', 20)->nullable();
            $table->integer('next_number')->default(1);
            $table->integer('padding')->default(6);
            $table->string('separator', 5)->default('-');
            $table->boolean('include_year')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        $tables = [
            'number_series', 'email_templates', 'custom_field_values', 'custom_fields',
            'tasks', 'projects', 'delivery_challan_items', 'delivery_challans',
            'price_list_items', 'price_lists', 'item_batches', 'warehouse_bins',
            'recurring_invoices', 'attachments', 'currencies', 'discount_slabs',
            'notifications', 'activity_logs', 'payroll_details', 'payroll',
            'payroll_components', 'budget_items', 'budgets', 'expenses',
            'expense_categories', 'bank_reconciliation_items', 'bank_reconciliations',
        ];

        foreach ($tables as $table) {
            Schema::dropIfExists($table);
        }
    }
};
