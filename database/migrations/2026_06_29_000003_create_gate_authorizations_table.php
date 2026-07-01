<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('gate_authorizations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('gate_id')->constrained('withdrawal_gates')->cascadeOnDelete();
            $table->foreignId('withdrawal_id')->nullable()->constrained()->nullOnDelete();
            $table->string('proof_image')->nullable();
            $table->enum('status', ['pending','approved','rejected','used'])->default('pending');
            $table->string('authorization_code', 20)->nullable();
            $table->timestamp('code_verified_at')->nullable();
            $table->string('admin_note', 255)->nullable();
            $table->timestamp('expires_at')->nullable(); // approved auths expire after X days
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gate_authorizations');
    }
};
