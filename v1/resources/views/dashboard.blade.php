<x-base-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-lg text-[#A1A09A] leading-tight">
            {{ __('Tổng quan hiệu suất Free30s') }}
        </h2>
    </x-slot>
    @include('orders._light-theme')

    <style>
        .apexcharts-tooltip {
            background: #0b0b0b !important;
            border: 1px solid #1f1f1f !important;
            color: #ffffff !important;
        }

        .apexcharts-tooltip-title {
            background: #141414 !important;
            border-bottom: 1px solid #1f1f1f !important;
            color: #ffffff !important;
        }

        .apexcharts-tooltip-series-group,
        .apexcharts-tooltip-series-group span,
        .apexcharts-tooltip-text,
        .apexcharts-tooltip-text-label,
        .apexcharts-tooltip-text-value {
            color: #ffffff !important;
        }

    </style>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div style="display: none;" class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <x-welcome />
            </div>

            <div class="bg-white overflow-hidden border border-gray-300">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">{{ __('Orders overview') }}</h3>
                    </div>
                    {!! $ordersTrendChart->container() !!}
                </div>
            </div>

            <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-2">
                <div class="md:col-span-1 bg-white overflow-hidden border border-gray-300">
                    <div class="p-6 lg:p-8">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('Order status mix') }}</h3>
                        {!! $orderStatusChart->container() !!}
                    </div>
                </div>
                <div class="md:col-span-1 bg-white overflow-hidden border border-gray-300">
                    <div class="p-6 lg:p-8">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('Transaction mix') }}</h3>
                        {!! $transactionTypeChart->container() !!}
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden border border-gray-300">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('Wallet cashflow') }}</h3>
                    {!! $walletFlowChart->container() !!}
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        @once
            <script src="{{ $ordersTrendChart->cdn() }}"></script>
        @endonce
        <script>
            window.Apex = window.Apex || {};
            const existingTooltipConfig = window.Apex.tooltip || {};
            window.Apex.tooltip = Object.assign({}, existingTooltipConfig, {
                theme: 'dark',
                style: Object.assign({
                    fontSize: '13px',
                    fontFamily: 'Inter, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif',
                    color: '#ffffff'
                }, existingTooltipConfig.style || {}),
                fillSeriesColor: false
            });
        </script>
        {{ $ordersTrendChart->script() }}
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                if (window.ApexCharts && typeof window.ApexCharts.exec === 'function') {
                    window.setTimeout(() => {
                        window.ApexCharts.exec('{{ $ordersTrendChart->id() }}', 'updateOptions', {
                            chart: {
                                stacked: true,
                                type: 'bar'
                            },
                            plotOptions: {
                                bar: {
                                    horizontal: false,
                                    columnWidth: '55%'
                                }
                            }
                        });
                    }, 0);
                }
            });
        </script>
        {{ $orderStatusChart->script() }}
        {{ $transactionTypeChart->script() }}
        {{ $walletFlowChart->script() }}
    @endpush
</x-base-layout>
