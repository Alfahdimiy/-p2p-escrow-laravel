<?php

namespace App\Jobs;

use App\Enums\EscrowTradeStatus;
use App\Models\EscrowTrade;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CancelUnconfirmedTradeJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public EscrowTrade $escrowTrade)
    {
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        DB::transaction(function () {
            $trade = EscrowTrade::lockForUpdate()->find($this->escrowTrade->id);

            if (! $trade) {
                throw new ModelNotFoundException('Escrow trade not found for cancellation.');
            }

            if ($trade->status !== EscrowTradeStatus::Pending->value) {
                return;
            }

            $deadline = $trade->created_at->addMinutes($trade->payment_window_minutes);
            if (now()->greaterThanOrEqualTo($deadline)) {
                $trade->transitionStatus(
                    EscrowTradeStatus::Cancelled,
                    $trade->seller_id,
                    ['reason' => 'payment_window_expired']
                );

                $trade->seller->balance = bcadd($trade->seller->balance, $trade->asset_amount, 4);
                $trade->seller->save();

                $trade->logs()->create([
                    'user_id' => $trade->seller_id,
                    'action' => 'trade_auto_cancelled',
                    'details' => [
                        'expired_at' => now()->toISOStringString(),
                        'payment_window_minutes' => $trade->payment_window_minutes,
                    ],
                ]);

                Log::warning('Escrow trade automatically cancelled after expiration.', [
                    'trade_no' => $trade->trade_no,
                ]);
            }
        });
    }
}
