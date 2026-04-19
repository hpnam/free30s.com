<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BoosterServiceOrder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BoosterServiceOrderController extends Controller
{
    /**
     * Display a paginated list of orders with optional filters.
     */
    public function index(Request $request): View
    {
        $query = BoosterServiceOrder::query()
            ->with(['user', 'boosterService'])
            ->latest();

        $status = $request->input('status', 'pending');

        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        if ($search = $request->input('search')) {
            $query->where(function ($builder) use ($search) {
                $builder->where('id', $search)
                    ->orWhere('url', 'like', '%' . $search . '%')
                    ->orWhereHas('user', function ($q) use ($search) {
                        $q->where('name', 'like', '%' . $search . '%')
                            ->orWhere('email', 'like', '%' . $search . '%');
                    });
            });
        }

        if ($service = $request->input('service_id')) {
            $query->where('booster_service_id', $service);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->input('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->input('date_to'));
        }

        $orders = $query->paginate(20)->withQueryString();

        $services = \App\Models\BoosterService::orderBy('name')->get(['id', 'name']);

        return view('admin.orders.index', [
            'orders' => $orders,
            'services' => $services,
            'filters' => $request->only(['status', 'search', 'service_id', 'date_from', 'date_to']),
        ]);
    }

    /**
     * Update the status for the specified order.
     */
    public function updateStatus(Request $request, BoosterServiceOrder $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,processing,completed,cancelled,failed'],
        ]);

        $newStatus = $validated['status'];

        if ($order->status === $newStatus) {
            return back()->with('info', __('No changes were made because the order already has this status.'));
        }

        $order->status = $newStatus;
        $order->save();

        if ($newStatus === 'processing') {
            $order->processViaSmmcost();
            $order->refresh();
        }

        $statusLabel = __(ucfirst($order->status));
        $statusMessage = __('status updated to') . ' ' . $statusLabel;

        return back()->with('success', __('Order #:id :message', [
            'id' => $order->id,
            'message' => $statusMessage,
        ]));
    }
}
