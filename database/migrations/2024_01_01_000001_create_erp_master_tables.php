<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Company
        Schema::create('company', function (Blueprint $table) {
            $table->id();
            $table->string('name', 200);
            $table->string('address1', 200)->nullable();
            $table->string('address2', 200)->nullable();
            $table->string('address3', 200)->nullable();
            $table->string('city', 100)->nullable();
            $table->string('state', 100)->nullable();
            $table->string('pincode', 20)->nullable();
            $table->string('phone', 50)->nullable();
            $table->string('mobile', 50)->nullable();
            $table->string('email', 100)->nullable();
            $table->string('website', 200)->nullable();
            $table->string('gstin', 20)->nullable();
            $table->string('pan', 20)->nullable();
            $table->string('cin', 30)->nullable();
            $table->string('bankname', 100)->nullable();
            $table->string('bankacno', 50)->nullable();
            $table->string('bankifsc', 20)->nullable();
            $table->string('bankbranch', 100)->nullable();
            $table->string('taxtype', 10)->default('GST');
            $table->string('statecode', 5)->nullable();
            $table->string('logo', 500)->nullable();
            $table->decimal('tcsperc', 10, 2)->default(0);
            $table->timestamps();
        });

        // States
        Schema::create('states', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('code', 5);
            $table->timestamps();
        });

        // Units
        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->string('name', 50);
            $table->string('symbol', 20)->nullable();
            $table->integer('decm')->default(2);
            $table->timestamps();
        });

        // Unit Conversions
        Schema::create('unit_conversions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('from_unit_id')->constrained('units');
            $table->foreignId('to_unit_id')->constrained('units');
            $table->decimal('factor', 15, 6)->default(1);
            $table->timestamps();
        });

        // Bill Types
        Schema::create('bill_types', function (Blueprint $table) {
            $table->id();
            $table->string('name', 50);
            $table->string('prefix', 10)->nullable();
            $table->string('type', 10)->default('LC'); // LC=Local, IC=Interstate
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        // Rate Types
        Schema::create('rate_types', function (Blueprint $table) {
            $table->id();
            $table->string('name', 50);
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        // Places/Godowns
        Schema::create('places', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('address', 200)->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        // Sections
        Schema::create('sections', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        // Colors
        Schema::create('colors', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('code', 20)->nullable();
            $table->timestamps();
        });

        // Color Groups
        Schema::create('color_groups', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->timestamps();
        });

        Schema::create('color_group_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('color_group_id')->constrained('color_groups')->cascadeOnDelete();
            $table->foreignId('color_id')->constrained('colors');
            $table->timestamps();
        });

        // Sizes
        Schema::create('sizes', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->timestamps();
        });

        // Salesmen
        Schema::create('salesmen', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('phone', 50)->nullable();
            $table->decimal('commission_pct', 5, 2)->default(0);
            $table->boolean('active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('color_group_details');
        Schema::dropIfExists('color_groups');
        Schema::dropIfExists('salesmen');
        Schema::dropIfExists('sizes');
        Schema::dropIfExists('colors');
        Schema::dropIfExists('sections');
        Schema::dropIfExists('places');
        Schema::dropIfExists('rate_types');
        Schema::dropIfExists('bill_types');
        Schema::dropIfExists('unit_conversions');
        Schema::dropIfExists('units');
        Schema::dropIfExists('states');
        Schema::dropIfExists('company');
    }
};
