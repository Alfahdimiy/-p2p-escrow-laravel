<?php

namespace App\Models;

use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements AuthenticatableContract
{
    use HasApiTokens, HasFactory;

    protected $fillable = [
        'name',
        'email',
        'password',
        'balance',
        'currency',
    ];

    protected $casts = [
        'balance' => 'decimal:4',
    ];

    public function buyerTrades()
    {
        return $this->hasMany(EscrowTrade::class, 'buyer_id');
    }

    public function sellerTrades()
    {
        return $this->hasMany(EscrowTrade::class, 'seller_id');
    }
}
