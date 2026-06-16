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
        Schema::create('escrow_trades', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('trade_no', 32)->unique();
            $table->unsignedBigInteger('buyer_id');
            $table->unsignedBigInteger('seller_id');
            $table->decimal('asset_amount', 16, 8)->default(0.00000000);
            $table->decimal('fiat_amount', 16, 2)->default(0.00);
            $table->string('fiat_currency', 10)->default('USD');
            $table->enum('status', ['pending', 'funded', 'disputed', 'released', 'cancelled'])
                ->default('pending');
            $table->unsignedInteger('payment_window_minutes')->default(15);
            $table->timestamp('funded_at')->nullable();
            $table->timestamp('released_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();

            $table->foreign('buyer_id')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('seller_id')->references('id')->on('users')->cascadeOnDelete();

            $table->index('buyer_id');
            $table->index('seller_id');
            $table->index('status');
            $table->index('trade_no');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('escrow_trades');
    }
};
