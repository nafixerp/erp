<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Account Groups for Balance Sheet
        Schema::create('account_groups_bs', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('type', 20); // Asset, Liability, Income, Expense, Equity
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // Account Groups
        Schema::create('account_groups', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->foreignId('bs_group_id')->nullable()->constrained('account_groups_bs');
            $table->foreignId('parent_id')->nullable()->constrained('account_groups');
            $table->string('type', 20)->nullable(); // Sundry Debtors, Sundry Creditors, Bank, Cash, etc.
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // Account Master (Chart of Accounts)
        Schema::create('accounts', function (Blueprint $table) {
            $table->id();
            $table->string('name', 200);
            $table->string('alias', 100)->nullable();
            $table->foreignId('group_id')->constrained('account_groups');
            $table->decimal('opening_balance', 15, 2)->default(0);
            $table->string('opening_type', 2)->default('Dr'); // Dr or Cr
            $table->decimal('current_balance', 15, 2)->default(0);
            $table->string('balance_type', 2)->default('Dr');
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        // VAT/Tax Groups
        Schema::create('tax_groups', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('type', 10)->default('GST'); // GST, VAT
            $table->decimal('sgst_rate', 5, 2)->default(0);
            $table->decimal('cgst_rate', 5, 2)->default(0);
            $table->decimal('igst_rate', 5, 2)->default(0);
            $table->decimal('vat_rate', 5, 2)->default(0);
            $table->decimal('cess_rate', 5, 2)->default(0);
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        // Tax Table / Tax Percentage History
        Schema::create('tax_rates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tax_group_id')->constrained('tax_groups');
            $table->date('effective_from');
            $table->decimal('sgst_rate', 5, 2)->default(0);
            $table->decimal('cgst_rate', 5, 2)->default(0);
            $table->decimal('igst_rate', 5, 2)->default(0);
            $table->timestamps();
        });

        // Daybook (Journal Entries - Double Entry)
        Schema::create('journal_entries', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('voucher_type', 20); // Sales, Purchase, Receipt, Payment, Journal, Contra, CreditNote, DebitNote
            $table->string('voucher_no', 50);
            $table->foreignId('account_id')->constrained('accounts');
            $table->decimal('debit', 15, 2)->default(0);
            $table->decimal('credit', 15, 2)->default(0);
            $table->string('narration', 500)->nullable();
            $table->string('ref_type', 50)->nullable(); // sales, purchases, etc.
            $table->unsignedBigInteger('ref_id')->nullable();
            $table->foreignId('contra_account_id')->nullable()->constrained('accounts');
            $table->string('chq_no', 50)->nullable();
            $table->date('chq_date')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('accounts');
            $table->timestamps();

            $table->index(['date', 'voucher_type']);
            $table->index(['account_id', 'date']);
            $table->index(['ref_type', 'ref_id']);
        });

        // Journal Entry Partitions (for split entries)
        Schema::create('journal_entry_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('journal_entry_id')->constrained('journal_entries')->cascadeOnDelete();
            $table->foreignId('account_id')->constrained('accounts');
            $table->decimal('debit', 15, 2)->default(0);
            $table->decimal('credit', 15, 2)->default(0);
            $table->string('narration', 500)->nullable();
            $table->timestamps();
        });

        // Financial Year Settings
        Schema::create('financial_years', function (Blueprint $table) {
            $table->id();
            $table->date('start_date');
            $table->date('end_date');
            $table->string('label', 20);
            $table->boolean('is_active')->default(false);
            $table->boolean('is_locked')->default(false);
            $table->timestamps();
        });

        // Day Lock (prevent editing of closed days)
        Schema::create('day_locks', function (Blueprint $table) {
            $table->id();
            $table->date('lock_date');
            $table->boolean('is_locked')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('day_locks');
        Schema::dropIfExists('financial_years');
        Schema::dropIfExists('journal_entry_items');
        Schema::dropIfExists('journal_entries');
        Schema::dropIfExists('tax_rates');
        Schema::dropIfExists('tax_groups');
        Schema::dropIfExists('accounts');
        Schema::dropIfExists('account_groups');
        Schema::dropIfExists('account_groups_bs');
    }
};
