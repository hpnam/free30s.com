<?php

namespace App\Http\Controllers\Wallet;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WithdrawController extends Controller
{
    public function create(): View
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $wallet = $user->wallet;

        return view('wallet.withdraw', [
            'availableBalanceFormatted' => number_format($wallet->balanceFloat, 2) . ' ' . $wallet->currency,
            'withdrawDestinations' => [
                'bank' => __('Bank Account'),
                'e_wallet' => __('E-Wallet'),
                'crypto' => __('Crypto Address'),
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01'],
            'destination' => ['required', 'string'],
            'reference' => ['nullable', 'string'],
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $amount = $request->input('amount');

        try {
            // Create an unconfirmed withdrawal transaction.
            // An administrator must approve it before it is processed.
            $user->withdraw($amount, [
                'destination' => $request->input('destination'),
                'reference' => $request->input('reference'),
            ], false); // The third argument `false` keeps the transaction unconfirmed

            return redirect()
                ->route('wallet.dashboard')
                ->with('success', __('Withdrawal request for :amount submitted successfully.', ['amount' => $amount . ' ' . $user->wallet->currency]));
        } catch (\Bavix\Wallet\Exceptions\InsufficientFunds $e) {
            return back()->withInput()->withErrors(['amount' => __('Insufficient funds.')]);
        } catch (\Exception $e) {
            \Log::error('Withdrawal failed for user ' . Auth::id() . ': ' . $e->getMessage());
            return back()->withInput()->with('error', __('An unexpected error occurred. Please try again.'));
        }

    }
}
