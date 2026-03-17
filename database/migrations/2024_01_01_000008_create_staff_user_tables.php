<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Users
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('role', 20)->default('user'); // admin, manager, user, viewer
            $table->json('permissions')->nullable();
            $table->boolean('active')->default(true);
            $table->rememberToken();
            $table->timestamps();
        });

        // User Activity Log
        Schema::create('user_activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->string('action', 100);
            $table->string('module', 50)->nullable();
            $table->string('description', 500)->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->timestamps();
        });

        // Staff
        Schema::create('staff', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('designation', 100)->nullable();
            $table->string('department', 100)->nullable();
            $table->string('phone', 50)->nullable();
            $table->string('email', 100)->nullable();
            $table->string('address', 500)->nullable();
            $table->date('join_date')->nullable();
            $table->date('leave_date')->nullable();
            $table->decimal('salary', 15, 2)->default(0);
            $table->string('bank_account', 50)->nullable();
            $table->string('bank_ifsc', 20)->nullable();
            $table->string('pan', 20)->nullable();
            $table->string('aadhar', 20)->nullable();
            $table->boolean('active')->default(true);
            $table->foreignId('user_id')->nullable()->constrained('users');
            $table->timestamps();
        });

        // Staff Leave
        Schema::create('staff_leaves', function (Blueprint $table) {
            $table->id();
            $table->foreignId('staff_id')->constrained('staff')->cascadeOnDelete();
            $table->date('from_date');
            $table->date('to_date');
            $table->integer('days')->default(1);
            $table->string('leave_type', 50)->default('casual');
            $table->string('reason', 500)->nullable();
            $table->string('status', 20)->default('approved');
            $table->timestamps();
        });

        // Staff Attendance Log
        Schema::create('staff_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('staff_id')->constrained('staff')->cascadeOnDelete();
            $table->date('date');
            $table->time('time_in')->nullable();
            $table->time('time_out')->nullable();
            $table->string('status', 20)->default('present'); // present, absent, half_day, leave
            $table->string('notes', 500)->nullable();
            $table->timestamps();
        });

        // Password reset tokens
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        // Sessions
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });

        // Cache
        Schema::create('cache', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->mediumText('value');
            $table->integer('expiration');
        });

        Schema::create('cache_locks', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->string('owner');
            $table->integer('expiration');
        });

        // Settings / General Configuration
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('group', 50)->default('general');
            $table->string('key', 100);
            $table->text('value')->nullable();
            $table->string('type', 20)->default('string'); // string, integer, decimal, boolean, json
            $table->timestamps();

            $table->unique(['group', 'key']);
        });

        // Reminders
        Schema::create('reminders', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('title', 200);
            $table->text('description')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users');
            $table->boolean('is_completed')->default(false);
            $table->timestamps();
        });

        // Phone Book
        Schema::create('phone_book', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('company', 100)->nullable();
            $table->string('phone', 50)->nullable();
            $table->string('mobile', 50)->nullable();
            $table->string('email', 100)->nullable();
            $table->string('address', 500)->nullable();
            $table->string('notes', 500)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('phone_book');
        Schema::dropIfExists('reminders');
        Schema::dropIfExists('settings');
        Schema::dropIfExists('cache_locks');
        Schema::dropIfExists('cache');
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('staff_logs');
        Schema::dropIfExists('staff_leaves');
        Schema::dropIfExists('staff');
        Schema::dropIfExists('user_activity_logs');
        Schema::dropIfExists('users');
    }
};
