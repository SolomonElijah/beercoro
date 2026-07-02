<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('deposits', function (Blueprint $table) {
            $table->string('method', 20)->default('crypto')->after('user_id');
            $table->unsignedBigInteger('crypto_wallet_id')->nullable()->change();
            $table->string('crypto_symbol', 20)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('deposits', function (Blueprint $table) {
            $table->dropColumn('method');
            $table->unsignedBigInteger('crypto_wallet_id')->nullable(false)->change();
            $table->string('crypto_symbol', 20)->nullable(false)->change();
        });
    }
};
