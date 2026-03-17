<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Client Groups
        Schema::create('client_groups', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->decimal('discount_pct', 5, 2)->default(0);
            $table->timestamps();
        });

        // Client Routes
        Schema::create('client_routes', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->timestamps();
        });

        // Clients (Customers/Vendors)
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->string('name', 200);
            $table->string('alias', 100)->nullable();
            $table->string('type', 20)->default('customer'); // customer, vendor, both
            $table->string('address1', 200)->nullable();
            $table->string('address2', 200)->nullable();
            $table->string('address3', 200)->nullable();
            $table->string('city', 100)->nullable();
            $table->string('state', 100)->nullable();
            $table->string('pincode', 20)->nullable();
            $table->string('phone', 50)->nullable();
            $table->string('mobile', 50)->nullable();
            $table->string('email', 100)->nullable();
            $table->string('gstin', 20)->nullable();
            $table->string('pan', 20)->nullable();
            $table->string('aadhar', 20)->nullable();
            $table->foreignId('account_id')->nullable()->constrained('accounts');
            $table->foreignId('group_id')->nullable()->constrained('client_groups');
            $table->foreignId('route_id')->nullable()->constrained('client_routes');
            $table->foreignId('salesman_id')->nullable()->constrained('salesmen');
            $table->foreignId('rate_type_id')->nullable()->constrained('rate_types');
            $table->foreignId('state_id')->nullable()->constrained('states');
            $table->decimal('credit_limit', 15, 2)->default(0);
            $table->integer('credit_days')->default(0);
            $table->decimal('opening_balance', 15, 2)->default(0);
            $table->string('opening_type', 2)->default('Dr');
            $table->decimal('discount_pct', 5, 2)->default(0);
            $table->boolean('tcs_applicable')->default(false);
            $table->boolean('active')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('name');
            $table->index('gstin');
        });

        // Client Aging Table
        Schema::create('client_aging_tables', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->integer('days_from');
            $table->integer('days_to');
            $table->timestamps();
        });

        // Client Aging Records
        Schema::create('client_aging', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained('clients')->cascadeOnDelete();
            $table->foreignId('aging_table_id')->nullable()->constrained('client_aging_tables');
            $table->date('invoice_date');
            $table->string('invoice_no', 50);
            $table->decimal('amount', 15, 2)->default(0);
            $table->decimal('balance', 15, 2)->default(0);
            $table->integer('days_outstanding')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('client_aging');
        Schema::dropIfExists('client_aging_tables');
        Schema::dropIfExists('clients');
        Schema::dropIfExists('client_routes');
        Schema::dropIfExists('client_groups');
    }
};
