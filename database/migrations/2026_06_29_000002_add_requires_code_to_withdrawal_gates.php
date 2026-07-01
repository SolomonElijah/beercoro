<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('withdrawal_gates', function (Blueprint $table) {
            $table->boolean('requires_code')->default(false)->after('sort_order')
                ->comment('If true, an authorization code is generated and emailed when this gate is approved');
        });
    }

    public function down(): void
    {
        Schema::table('withdrawal_gates', function (Blueprint $table) {
            $table->dropColumn('requires_code');
        });
    }
};
