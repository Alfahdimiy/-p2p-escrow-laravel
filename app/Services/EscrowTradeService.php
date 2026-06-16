<?php

namespace App\Services;

use App\Enums\EscrowTradeStatus;
use App\Jobs\CancelUnconfirmedTradeJob;
use App\Models\EscrowTrade;
use App\Models\User;
use Illuminate\Database\DatabaseManager;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class EscrowTradeService
{
    public function __construct(protected DatabaseManager $db)
    {
    }

    /**
     * Initiate a trade by reserving seller assets and creating a pending escrow record.
     */
    public function initiateTrade(User $seller, int $buyerId, float|string $assetAmount, float|string $fiatAmount, string $fiatCurrency): EscrowTrade
    {
        return $this->db->transaction(function () use ($seller, $buyerId, $assetAmount, $fiatAmount, $fiatCurrency) {
            $seller->balance = bcsub($seller->balance, (string) $assetAmount, 4);
            if (bccomp($seller->balance, '0.0000', 4) < 0) {
                abort(422, 'Account balance cannot drop below zero.');
            }
            $seller->save();

            $trade = EscrowTrade::create([
                'trade_no' => 'P2P-'.now()->year.strtoupper(Str::random(8)),
                'buyer_id' => $buyerId,
                'seller_id' => $seller->id,
                'asset_amount' => $assetAmount,
                'fiat_amount' => $fiatAmount,
                'fiat_currency' => strtoupper($fiatCurrency),
                'status' => EscrowTradeStatus::Pending->value,
                'payment_window_minutes' => 15,
            ]);

            CancelUnconfirmedTradeJob::dispatch($trade)->delay(now()->addMinutes($trade->payment_window_minutes));

            return $trade;
        });
    }

    /**
     * Confirm payment and move trade to funded.
     */
    public function confirmPayment(EscrowTrade $trade, User $buyer): EscrowTrade
    {
        return $this->db->transaction(function () use ($trade, $buyer) {
            $trade->transitionStatus(
                EscrowTradeStatus::Funded,
                $buyer->id,
                ['confirmed_at' => now()->toISOStringString()]
            );

            return $trade;
        });
    }

    /**
     * Release escrow and transfer reserved asset balance to buyer.
     */
    public function releaseEscrow(EscrowTrade $trade, User $seller): EscrowTrade
    {
        return $this->db->transaction(function () use ($trade, $seller) {
            $buyer = User::lockForUpdate()->find($trade->buyer_id);
            abort_if(! $buyer, 404, 'Buyer account not found.');

            $trade->transitionStatus(
                EscrowTradeStatus::Released,
                $seller->id,
                ['released_at' => now()->toISOStringString()]
            );

            $buyer->balance = bcadd($buyer->balance, $trade->asset_amount, 4);
            $buyer->save();

            return $trade;
        });
    }
}
