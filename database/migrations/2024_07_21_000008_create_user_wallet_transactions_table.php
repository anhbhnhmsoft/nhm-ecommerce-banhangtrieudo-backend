<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('user_wallet_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('wallet_id')->constrained('user_wallets')->onDelete('cascade');
            $table->unsignedBigInteger('foreign_key')->nullable();
            $table->unsignedSmallInteger('type');
            $table->string('transaction_code');
            $table->string('transaction_id')->nullable();
            $table->jsonb('metadata')->nullable();
            $table->decimal('money_amount', 15, 2)->nullable();
            $table->decimal('balance_after', 15, 2)->nullable();
            $table->decimal('exchange_rate_point', 15, 2)->nullable();
            $table->decimal('point_amount', 15, 2)->nullable();
            $table->unsignedSmallInteger('status');
            $table->string('description')->nullable();
            $table->timestamp('expired_at')->nullable();
            $table->timestamps();

            $table->index('wallet_id');
            $table->index('transaction_id');
            $table->index(['type', 'foreign_key']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_wallet_transactions');
    }
};
