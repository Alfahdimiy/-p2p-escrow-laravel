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
        Schema::create('escrow_logs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('escrow_trade_id');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('action', 120);
            $table->json('details')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->foreign('escrow_trade_id')->references('id')->on('escrow_trades')->cascadeOnDelete();
            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();

            $table->index('escrow_trade_id');
            $table->index('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('escrow_logs');
    }
};
