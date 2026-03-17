<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Collections/Receipts
        Schema::create('collections', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('receipt_no', 50);
            $table->foreignId('client_id')->constrained('clients');
            $table->foreignId('account_id')->nullable()->constrained('accounts');
            $table->string('payment_mode', 20); // cash, cheque, bank_transfer, upi
            $table->decimal('amount', 15, 2)->default(0);
            $table->decimal('discount', 15, 2)->default(0);
            $table->string('cheque_no', 50)->nullable();
            $table->date('cheque_date')->nullable();
            $table->string('bank_name', 100)->nullable();
            $table->string('upi_ref', 50)->nullable();
            $table->string('narration', 500)->nullable();
            $table->string('status', 20)->default('confirmed');
            $table->foreignId('created_by')->nullable();
            $table->timestamps();
        });

        // Payments
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('payment_no', 50);
            $table->foreignId('client_id')->constrained('clients');
            $table->foreignId('account_id')->nullable()->constrained('accounts');
            $table->string('payment_mode', 20);
            $table->decimal('amount', 15, 2)->default(0);
            $table->decimal('discount', 15, 2)->default(0);
            $table->string('cheque_no', 50)->nullable();
            $table->date('cheque_date')->nullable();
            $table->string('bank_name', 100)->nullable();
            $table->string('upi_ref', 50)->nullable();
            $table->string('narration', 500)->nullable();
            $table->string('status', 20)->default('confirmed');
            $table->foreignId('created_by')->nullable();
            $table->timestamps();
        });

        // PDC (Post Dated Cheques)
        Schema::create('pdc_cheques', function (Blueprint $table) {
            $table->id();
            $table->string('type', 10); // received, issued
            $table->foreignId('client_id')->constrained('clients');
            $table->string('cheque_no', 50);
            $table->date('cheque_date');
            $table->decimal('amount', 15, 2)->default(0);
            $table->string('bank_name', 100)->nullable();
            $table->string('status', 20)->default('pending'); // pending, deposited, cleared, bounced, cancelled
            $table->date('deposit_date')->nullable();
            $table->date('clear_date')->nullable();
            $table->string('narration', 500)->nullable();
            $table->timestamps();
        });

        // Credit/Debit Notes
        Schema::create('credit_debit_notes', function (Blueprint $table) {
            $table->id();
            $table->string('type', 10); // credit, debit
            $table->date('date');
            $table->string('note_no', 50);
            $table->foreignId('client_id')->constrained('clients');
            $table->foreignId('account_id')->nullable()->constrained('accounts');
            $table->decimal('amount', 15, 2)->default(0);
            $table->decimal('sgst_amount', 15, 2)->default(0);
            $table->decimal('cgst_amount', 15, 2)->default(0);
            $table->decimal('igst_amount', 15, 2)->default(0);
            $table->decimal('total_amount', 15, 2)->default(0);
            $table->string('reason', 500)->nullable();
            $table->string('original_invoice', 50)->nullable();
            $table->string('status', 20)->default('confirmed');
            $table->foreignId('created_by')->nullable();
            $table->timestamps();
        });

        // Cheque List/Register
        Schema::create('cheque_register', function (Blueprint $table) {
            $table->id();
            $table->string('type', 10); // issued, received
            $table->date('date');
            $table->string('cheque_no', 50);
            $table->date('cheque_date');
            $table->foreignId('client_id')->nullable()->constrained('clients');
            $table->foreignId('account_id')->nullable()->constrained('accounts');
            $table->decimal('amount', 15, 2)->default(0);
            $table->string('bank_name', 100)->nullable();
            $table->string('status', 20)->default('issued'); // issued, cleared, bounced
            $table->string('narration', 500)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cheque_register');
        Schema::dropIfExists('credit_debit_notes');
        Schema::dropIfExists('pdc_cheques');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('collections');
    }
};
