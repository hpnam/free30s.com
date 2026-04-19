<?php

namespace App\Http\Controllers;

use App\Models\BoosterServiceOrder;
use App\Models\User;
use ArielMejiaDev\LarapexCharts\Facades\LarapexChart;
use Bavix\Wallet\Models\Transaction;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        /** @var User $user */
        $user = Auth::user();

        $ordersTrendChart = $this->buildOrdersTrendChart($user);
        $orderStatusChart = $this->buildOrderStatusChart($user);
        $walletFlowChart = $this->buildWalletFlowChart($user);
        $transactionTypeChart = $this->buildTransactionTypeChart($user);

        return view('dashboard', compact('ordersTrendChart', 'orderStatusChart', 'walletFlowChart', 'transactionTypeChart'));
    }

    private function monthRange(int $months = 6): Collection
    {
        $start = now()->subMonths($months - 1)->startOfMonth();

        return collect(range(0, $months - 1))->map(fn (int $offset) => $start->copy()->addMonths($offset));
    }

    private function buildOrdersTrendChart(User $user)
    {
        $months = $this->monthRange();
        $startDate = $months->first()->copy()->startOfMonth();

        $orders = BoosterServiceOrder::query()
            ->where('user_id', $user->getKey())
            ->where('created_at', '>=', $startDate)
            ->with('boosterService:id,name')
            ->get();

        $ordersByMonth = $orders->groupBy(fn (BoosterServiceOrder $order) => $order->created_at->format('Y-m'));

        $totalOrdersSeries = $months->map(function ($month) use ($ordersByMonth) {
            $key = $month->format('Y-m');

            return (int) optional($ordersByMonth->get($key))->count();
        });

        $serviceSeries = [];
        foreach ($orders as $order) {
            $serviceName = optional($order->boosterService)->name ?? __('Unknown service');
            $monthKey = $order->created_at->format('Y-m');

            if (! isset($serviceSeries[$serviceName])) {
                $serviceSeries[$serviceName] = [];
            }

            $serviceSeries[$serviceName][$monthKey] = ($serviceSeries[$serviceName][$monthKey] ?? 0) + 1;
        }

        $serviceSeries = collect($serviceSeries)->map(function (array $counts) use ($months) {
            return $months->map(function ($month) use ($counts) {
                $key = $month->format('Y-m');

                return (int) ($counts[$key] ?? 0);
            })->toArray();
        });

        $baseColors = [
            '#6366F1', '#22C55E', '#F97316', '#14B8A6', '#EC4899',
            '#0EA5E9', '#FACC15', '#8B5CF6', '#EF4444', '#10B981',
        ];
        $seriesCount = 1 + $serviceSeries->count();
        $colors = [];
        $baseCount = count($baseColors);
        for ($i = 0; $i < $seriesCount; $i++) {
            $colors[] = $baseColors[$i % $baseCount];
        }

        $chart = LarapexChart::barChart()
            ->setTitle(__('Orders in the last :count months', ['count' => $months->count()]))
            ->setSubtitle(__('Track how many booster orders you placed recently by service'))
            ->setXAxis($months->map(fn ($month) => $month->translatedFormat('M Y'))->toArray())
            ->addData(__('Total orders'), $totalOrdersSeries->toArray());

        foreach ($serviceSeries as $serviceName => $seriesData) {
            $chart->addData($serviceName, $seriesData);
        }

        $chart->setColors($colors)
            ->setHorizontal(false)
            ->setHeight(280);

        return $chart;
    }

    private function buildOrderStatusChart(User $user)
    {
        $statusCounts = BoosterServiceOrder::query()
            ->where('user_id', $user->getKey())
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->filter(fn ($total) => (int) $total > 0);

        if ($statusCounts->isEmpty()) {
            return LarapexChart::donutChart()
                ->setTitle(__('Order status distribution'))
                ->setSubtitle(__('No orders yet'))
                ->setLabels([__('No orders yet')])
                ->addData([1])
                ->setColors(['#A1A09A'])
                ->setHeight(320);
        }

        $labels = $statusCounts->keys()->map(function (?string $status) {
            return $status ? Str::of($status)->replace('_', ' ')->title()->toString() : __('Unknown');
        })->toArray();

        return LarapexChart::donutChart()
            ->setTitle(__('Order status distribution'))
            ->setLabels($labels)
            ->addData($statusCounts->values()->map(fn ($count) => (int) $count)->toArray())
            ->setColors(['#22C55E', '#F97316', '#6366F1', '#EF4444', '#14B8A6'])
            ->setHeight(280);
    }

    private function buildWalletFlowChart(User $user)
    {
        $wallet = $user->wallet;
        $months = $this->monthRange();

        if (!$wallet) {
            return LarapexChart::lineChart()
                ->setTitle(__('Wallet activity'))
                ->setSubtitle(__('No wallet transactions yet'))
                ->setXAxis($months->map(fn ($month) => $month->translatedFormat('M Y'))->toArray())
                ->addData(__('Deposits'), array_fill(0, $months->count(), 0))
                ->addData(__('Withdrawals'), array_fill(0, $months->count(), 0))
                ->setColors(['#22C55E', '#EF4444'])
                ->setHeight(360);
        }

        $decimalPlaces = $wallet->decimal_places ?? 2;
        $divider = 10 ** $decimalPlaces;

        $transactions = $user->walletTransactions()
            ->where('confirmed', true)
            ->where('created_at', '>=', $months->first()->copy()->startOfMonth())
            ->get(['type', 'amount', 'created_at']);

        $grouped = $transactions->groupBy(fn ($transaction) => $transaction->created_at->format('Y-m'));

        $deposits = [];
        $withdrawals = [];

        foreach ($months as $month) {
            $key = $month->format('Y-m');
            $monthly = $grouped->get($key, collect());
            $depositSum = $monthly->where('type', Transaction::TYPE_DEPOSIT)->sum('amount');
            $withdrawSum = $monthly->where('type', Transaction::TYPE_WITHDRAW)->sum('amount');
            $deposits[] = round($depositSum / $divider, $decimalPlaces);
            $withdrawals[] = round(abs($withdrawSum) / $divider, $decimalPlaces);
        }

        return LarapexChart::lineChart()
            ->setTitle(__('Wallet activity'))
            ->setSubtitle(__('Deposits vs withdrawals'))
            ->setXAxis($months->map(fn ($month) => $month->translatedFormat('M Y'))->toArray())
            ->addData(__('Deposits'), $deposits)
            ->addData(__('Withdrawals'), $withdrawals)
            ->setColors(['#22C55E', '#EF4444'])
            ->setMarkers(['#22C55E', '#EF4444'], 4, 8)
            ->setHeight(360);
    }

    private function buildTransactionTypeChart(User $user)
    {
        $wallet = $user->wallet;

        if (!$wallet) {
            return LarapexChart::donutChart()
                ->setTitle(__('Transaction mix'))
                ->setSubtitle(__('No wallet yet'))
                ->setLabels([__('No transactions yet')])
                ->addData([1])
                ->setColors(['#A1A09A'])
                ->setHeight(280);
        }

        $typeCounts = $user->walletTransactions()
            ->where('confirmed', true)
            ->select('type', DB::raw('COUNT(*) as total'))
            ->groupBy('type')
            ->pluck('total', 'type')
            ->filter(fn ($total) => (int) $total > 0);

        if ($typeCounts->isEmpty()) {
            return LarapexChart::donutChart()
                ->setTitle(__('Transaction mix'))
                ->setSubtitle(__('No transactions yet'))
                ->setLabels([__('No transactions yet')])
                ->addData([1])
                ->setColors(['#A1A09A'])
                ->setHeight(280);
        }

        $labels = $typeCounts->keys()->map(function (?string $type) {
            return match ($type) {
                Transaction::TYPE_DEPOSIT => __('Deposits'),
                Transaction::TYPE_WITHDRAW => __('Withdrawals'),
                default => __('Other'),
            };
        })->toArray();

        return LarapexChart::donutChart()
            ->setTitle(__('Transaction mix'))
            ->setLabels($labels)
            ->addData($typeCounts->values()->map(fn ($count) => (int) $count)->toArray())
            ->setColors(['#22C55E', '#EF4444', '#6366F1', '#F97316', '#14B8A6'])
            ->setHeight(280);
    }
}
