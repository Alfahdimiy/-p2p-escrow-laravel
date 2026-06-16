<?php

namespace App\Http\Controllers;

use App\Enums\EscrowTradeStatus;
use App\Services\EscrowTradeService;
use App\Models\EscrowTrade;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;

class P2PEscrowController extends Controller
{
    public function __construct(protected EscrowTradeService $escrowService)
    {
    }

    /**
     * Initiate a new escrow trade and reserve seller assets.
     */
    public function initiateTrade(Request $request): JsonResponse
    {
        $request->validate([
            'buyer_id' => 'required|exists:users,id',
            'asset_amount' => 'required|numeric|min:0.00000001',
            'fiat_amount' => 'required|numeric|min:0.01',
            'fiat_currency' => 'required|string|max:10',
        ]);

        $seller = Auth::user();
        Gate::authorize('initiate', [EscrowTrade::class, $request->buyer_id]);
        abort_if($seller->balance < $request->asset_amount, 422, 'Insufficient asset balance.');

        $trade = $this->escrowService->initiateTrade(
            $seller,
            $request->buyer_id,
            $request->asset_amount,
            $request->fiat_amount,
            $request->fiat_currency,
        );

        return response()->json(['trade' => $trade], 201);
    }

    }

    /**
     * Confirm that buyer has paid and transition the trade to funded.
     */
    public function confirmPayment(Request $request, EscrowTrade $trade): JsonResponse
    {
        $user = Auth::user();
        Gate::authorize('confirmPayment', $trade);

        $trade = $this->escrowService->confirmPayment($trade, $user);

        return response()->json(['trade' => $trade], 200);
    }

    }

    /**
     * Release escrow assets to the buyer after seller approval.
     */
    public function releaseEscrow(Request $request, EscrowTrade $trade): JsonResponse
    {
        $user = Auth::user();
        Gate::authorize('release', $trade);

        $trade = $this->escrowService->releaseEscrow($trade, $user);

        return response()->json(['trade' => $trade], 200);
    }

    }
}
