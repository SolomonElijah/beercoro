<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('crypto_wallets', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('symbol', 20);
            $table->string('network')->nullable();
            $table->string('wallet_address');
            $table->string('logo')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('for_deposit')->default(true);
            $table->boolean('for_withdrawal')->default(true);
            $table->text('instructions')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('crypto_wallets');
    }
};
