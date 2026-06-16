<?php

namespace App\Models;

use App\Enums\EscrowTradeStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class EscrowTrade extends Model
{
    use HasFactory;

    protected $fillable = [
        'trade_no',
        'buyer_id',
        'seller_id',
        'asset_amount',
        'fiat_amount',
        'fiat_currency',
        'status',
        'payment_window_minutes',
        'funded_at',
        'released_at',
        'cancelled_at',
    ];

    protected $casts = [
        'asset_amount' => 'decimal:8',
        'fiat_amount' => 'decimal:2',
        'payment_window_minutes' => 'integer',
        'funded_at' => 'datetime',
        'released_at' => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    public function buyer()
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function logs()
    {
        return $this->hasMany(EscrowLog::class);
    }

    public function getStatusEnum(): EscrowTradeStatus
    {
        return EscrowTradeStatus::from($this->status);
    }

    public function canTransitionTo(EscrowTradeStatus $nextStatus): bool
    {
        return in_array($nextStatus->value, EscrowTradeStatus::allowedTransitions()[$this->status] ?? [], true);
    }

    public function transitionStatus(EscrowTradeStatus $nextStatus, ?int $actorId = null, array $details = []): void
    {
        if (! $this->canTransitionTo($nextStatus)) {
            throw new \InvalidArgumentException(sprintf('Invalid status transition from %s to %s.', $this->status, $nextStatus->value));
        }

        $this->status = $nextStatus->value;

        if ($nextStatus === EscrowTradeStatus::Funded) {
            $this->funded_at = now();
        }

        if ($nextStatus === EscrowTradeStatus::Released) {
            $this->released_at = now();
        }

        if ($nextStatus === EscrowTradeStatus::Cancelled) {
            $this->cancelled_at = now();
        }

        $this->save();
        $this->logs()->create([
            'user_id' => $actorId,
            'action' => sprintf('status_changed_to_%s', $nextStatus->value),
            'details' => array_merge($details, ['previous_status' => $this->getOriginal('status') ?? null]),
        ]);

        Log::info('Escrow trade status changed.', [
            'trade_id' => $this->id,
            'trade_no' => $this->trade_no,
            'new_status' => $nextStatus->value,
            'actor_id' => $actorId,
        ]);
    }
}
