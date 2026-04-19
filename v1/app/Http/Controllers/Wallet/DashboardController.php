<?php

namespace App\Http\Controllers\Wallet;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $wallet = $user->wallet;

        // Paginate the wallet transactions similar to the orders table
        $transactions = $wallet->transactions()
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('wallet.dashboard', [
            'availableBalanceFormatted' => number_format($wallet->balanceFloat) . ' ' . $wallet->currency,
            'balanceRefreshedAt' => now(), // Or pull from a real data source if available
            'pendingTotalFormatted' => number_format(
                $wallet->transactions()->where('type', 'deposit')->where('confirmed', false)->sum('amount') / (10 ** $wallet->decimal_places)
            ) . ' ' . $wallet->currency,
            'lifetimeEarningsFormatted' => number_format($wallet->transactions()->where('type', 'deposit')->sum('amount') / (10 ** $wallet->decimal_places)) . ' ' . $wallet->currency,
            'transactions' => $transactions,
            'depositMethods' => [
                'bank_transfer' => __('Bank Transfer'),
                'mono_transfer' => __('Mono Transfer'),
            ],
            'minimumDepositFormatted' => number_format(10000) . ' ' . $wallet->currency, // Example
            'withdrawDestinations' => [
                'bank' => __('Bank Account'),
                'e_wallet' => __('E-Wallet'),
                'crypto' => __('Crypto Address'),
            ],
        ]);
    }
}
