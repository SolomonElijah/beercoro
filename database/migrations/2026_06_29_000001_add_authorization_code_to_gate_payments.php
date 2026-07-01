<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('gate_payments', function (Blueprint $table) {
            $table->string('authorization_code', 20)->nullable()->after('approved_at');
            $table->string('admin_note', 255)->nullable()->after('authorization_code');
        });
    }

    public function down(): void
    {
        Schema::table('gate_payments', function (Blueprint $table) {
            $table->dropColumn(['authorization_code', 'admin_note']);
        });
    }
};
