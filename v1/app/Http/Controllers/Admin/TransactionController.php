<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Bavix\Wallet\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransactionController extends Controller
{
    /**
     * Display the list of pending transactions.
     */
    public function index(Request $request): View
    {
        $query = Transaction::query()->with(['payable', 'wallet'])->latest();

        $status = $request->input('status', 'pending');

        if ($status === 'pending') {
            $query->where('confirmed', false);
        } elseif ($status === 'completed') {
            $query->where('confirmed', true);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->input('type'));
        }

        if ($search = $request->input('search')) {
            $query->whereHasMorph(
                'payable',
                [\App\Models\User::class],
                function ($builder) use ($search) {
                    $builder->where('name', 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%');
                }
            );
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->input('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->input('date_to'));
        }

        $transactions = $query->paginate(20)->withQueryString();

        return view('admin.transactions.index', [
            'transactions' => $transactions,
            'filters' => $request->only(['type', 'status', 'search', 'date_from', 'date_to']),
        ]);
    }

    /**
     * Approve a transaction.
     */
    public function confirm(Transaction $transaction): RedirectResponse
    {
        if ($transaction->confirmed) {
            return back()->with('error', __('Transaction is already confirmed.'));
        }

        // Use forceConfirm to bypass balance checks when an admin approves a deposit
        $transaction->wallet->forceConfirm($transaction);

        // Update the meta data to mark it as approved instead of removing it
        $transaction->meta = array_merge($transaction->meta ?? [], ['status' => 'approved']);
        $transaction->save();

        return back()->with('success', __('Transaction #:id confirmed successfully.', ['id' => $transaction->id]));
    }

    /**
     * Reject a transaction.
     */
    public function reject(Transaction $transaction): RedirectResponse
    {
        if ($transaction->confirmed) {
            return back()->with('error', __('Cannot reject a confirmed transaction.'));
        }

        // Update the meta data to mark it as rejected instead of deleting it
        $transaction->meta = array_merge($transaction->meta ?? [], ['status' => 'rejected']);
        // Flag it as "confirmed" so it no longer appears in the pending queue
        $transaction->confirmed = true; 
        $transaction->save();

        return back()->with('success', __('Transaction #:id rejected.', ['id' => $transaction->id]));
    }
}
