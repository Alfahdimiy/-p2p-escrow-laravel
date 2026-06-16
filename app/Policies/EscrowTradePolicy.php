<?php

namespace App\Policies;

use App\Models\EscrowTrade;
use App\Models\User;

class EscrowTradePolicy
{
    public function view(User $user, EscrowTrade $trade): bool
    {
        return $user->id === $trade->buyer_id || $user->id === $trade->seller_id;
    }

    public function initiate(User $user, int $buyerId): bool
    {
        return $user->id !== $buyerId;
    }

    public function confirmPayment(User $user, EscrowTrade $trade): bool
    {
        return $user->id === $trade->buyer_id && $trade->status === 'pending';
    }

    public function release(User $user, EscrowTrade $trade): bool
    {
        return $user->id === $trade->seller_id && $trade->status === 'funded';
    }
}
