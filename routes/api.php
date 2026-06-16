<?php

use App\Http\Controllers\P2PEscrowController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::post('sanctum/token', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('escrow/initiate', [P2PEscrowController::class, 'initiateTrade']);
    Route::post('escrow/{trade}/confirm-payment', [P2PEscrowController::class, 'confirmPayment']);
    Route::post('escrow/{trade}/release', [P2PEscrowController::class, 'releaseEscrow']);
});
