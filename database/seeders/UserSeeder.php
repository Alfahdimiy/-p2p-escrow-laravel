<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $seller = User::updateOrCreate([
            'email' => 'seller@example.com',
        ], [
            'name' => 'Seller One',
            'password' => Hash::make('password'),
            'balance' => '100.0000',
            'currency' => 'USD',
        ]);

        $buyer = User::updateOrCreate([
            'email' => 'buyer@example.com',
        ], [
            'name' => 'Buyer One',
            'password' => Hash::make('password'),
            'balance' => '10.0000',
            'currency' => 'USD',
        ]);

        $sellerToken = $seller->createToken('seed-token')->plainTextToken;
        $buyerToken = $buyer->createToken('seed-token')->plainTextToken;

        Log::info('Seeded users with tokens', [
            'seller' => ['email' => $seller->email, 'token' => $sellerToken],
            'buyer' => ['email' => $buyer->email, 'token' => $buyerToken],
        ]);

        // Also write tokens to storage for easy retrieval
        file_put_contents(storage_path('app/seed_tokens.json'), json_encode([
            'seller' => ['email' => $seller->email, 'token' => $sellerToken],
            'buyer' => ['email' => $buyer->email, 'token' => $buyerToken],
        ], JSON_PRETTY_PRINT));
    }
}
