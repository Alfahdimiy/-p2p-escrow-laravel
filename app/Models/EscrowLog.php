<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EscrowLog extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'escrow_trade_id',
        'user_id',
        'action',
        'details',
        'created_at',
    ];

    protected $casts = [
        'details' => 'array',
        'created_at' => 'datetime',
    ];

    public function escrowTrade()
    {
        return $this->belongsTo(EscrowTrade::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
