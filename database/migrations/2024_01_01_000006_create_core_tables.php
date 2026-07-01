<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // User purchased packages
        Schema::create('user_packages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('package_id')->constrained()->cascadeOnDelete();
            $table->foreignId('deposit_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('price_paid_usd', 20, 8);
            $table->decimal('daily_income_usd', 20, 8);
            $table->integer('validity_days');
            $table->integer('days_remaining');
            $table->decimal('total_earned_usd', 20, 8)->default(0);
            $table->decimal('total_income_usd', 20, 8);
            $table->timestamp('purchased_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('last_income_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Withdrawal gates (IMF, COT, PIN, etc.)
        Schema::create('withdrawal_gates', function (Blueprint $table) {
            $table->id();
            $table->string('gate_type', 50)->unique(); // imf, cot, pin, tax, etc.
            $table->string('label');
            $table->decimal('amount_usd', 20, 8)->default(0);
            $table->boolean('is_active')->default(false);
            $table->text('description')->nullable();
            $table->text('instructions')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // Withdrawals
        Schema::create('withdrawals', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('wallet_type', ['income', 'referral']);
            $table->decimal('amount_usd', 20, 8);
            $table->string('crypto_symbol', 20);
            $table->string('crypto_address');
            $table->enum('status', ['pending', 'gate_pending', 'approved', 'rejected', 'paid'])->default('pending');
            $table->json('gates_cleared')->nullable();
            $table->json('gates_required')->nullable();
            $table->text('admin_note')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // Gate payments
        Schema::create('gate_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('withdrawal_id')->constrained()->cascadeOnDelete();
            $table->foreignId('gate_id')->constrained('withdrawal_gates')->cascadeOnDelete();
            $table->decimal('amount_usd', 20, 8);
            $table->string('proof_image')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });

        // Referral commissions
        Schema::create('referral_commissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('referrer_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('referred_user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('user_package_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('amount_usd', 20, 8);
            $table->enum('status', ['pending', 'credited'])->default('credited');
            $table->timestamp('credited_at')->nullable();
            $table->timestamps();
        });

        // Daily income logs
        Schema::create('daily_income_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_package_id')->constrained()->cascadeOnDelete();
            $table->decimal('amount_usd', 20, 8);
            $table->date('income_date');
            $table->timestamps();

            $table->unique(['user_package_id', 'income_date']);
        });

        // Master transaction ledger
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('type', [
                'deposit', 'package_purchase', 'daily_income',
                'referral_commission', 'withdrawal', 'gate_payment',
                'admin_credit', 'admin_debit'
            ]);
            $table->enum('direction', ['credit', 'debit']);
            $table->decimal('amount_usd', 20, 8);
            $table->string('wallet')->nullable(); // income, referral, system
            $table->decimal('balance_before', 20, 8)->default(0);
            $table->decimal('balance_after', 20, 8)->default(0);
            $table->text('description')->nullable();
            $table->string('related_type')->nullable();
            $table->unsignedBigInteger('related_id')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
        Schema::dropIfExists('daily_income_logs');
        Schema::dropIfExists('referral_commissions');
        Schema::dropIfExists('gate_payments');
        Schema::dropIfExists('withdrawals');
        Schema::dropIfExists('withdrawal_gates');
        Schema::dropIfExists('user_packages');
    }
};
