<?php

namespace App\Http\Controllers\Wallet;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Bavix\Wallet\Exceptions\AmountInvalid;
use Bavix\Wallet\Models\Transaction;
use Bavix\Wallet\Traits\HasWallet;

class DepositController extends Controller
{
    public function create(): View
    {
        return view('wallet.deposit', [
            'minimumDepositFormatted' => null,
            'depositMethods' => [
                'bank_transfer' => __('Bank Transfer'),
                'mono_transfer' => __('Mono Transfer'),
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01'],
            'method' => ['required', 'string'],
            'notes' => ['nullable', 'string'],
        ]);

        try {
            /** @var \App\Models\User $user */
            $user = Auth::user();
            $amount = $request->input('amount');

            // Create an unconfirmed deposit transaction.
            // An administrator must confirm it before the balance is updated.
            $transaction = $user->deposit($amount, [
                'method' => $request->input('method'),
                'notes'  => $request->input('notes'),
            ], false); // The third argument `false` keeps the transaction unconfirmed

            $wallet = $user->wallet;
            $formattedAmount = number_format($transaction->amount / (10 ** $wallet->decimal_places), $wallet->decimal_places) . ' ' . $wallet->s;

            // Redirect back to the wallet dashboard with a success message.
            return redirect()->route('wallet.dashboard')->with('success', __('Deposit of :amount was successful!', ['amount' => $formattedAmount]));

        } catch (AmountInvalid $e) {
            // Handle cases where the amount is invalid (e.g., negative)
            return back()->withInput()->withErrors(['amount' => $e->getMessage()]);
        } catch (\Exception $e) {
            // Log any other unexpected errors for debugging
            \Log::error('Deposit failed for user ' . Auth::id() . ': ' . $e->getMessage());

            // Redirect back with a generic error message
            return back()->withInput()->with('error', __('An unexpected error occurred. Please try again.'));
        }

        return redirect()
            ->route('wallet.dashboard')
            ->with('status', __('Deposit request submitted.'));
    }
}
