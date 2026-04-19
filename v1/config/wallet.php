<?php

use Bavix\Wallet\Models\Transaction;
use Bavix\Wallet\Models\Transfer;
use Bavix\Wallet\Models\Wallet;
use Bavix\Wallet\Services\CommonService;
use Bavix\Wallet\Services\ExchangeService;
use Bavix\Wallet\Services\WalletService;

return [
    /*
    |--------------------------------------------------------------------------
    | Package Version
    |--------------------------------------------------------------------------
    */
    'package' => [
        'version' => '11.x-dev',
    ],

    /*
    |--------------------------------------------------------------------------
    | Custom services
    |--------------------------------------------------------------------------
    */
    'services' => [
        'exchange' => ExchangeService::class,
        'common' => CommonService::class,
        'wallet' => WalletService::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Models
    |--------------------------------------------------------------------------
    */
    'transaction' => [
        'table' => 'transactions',
        'model' => Transaction::class,
    ],
    'transfer' => [
        'table' => 'transfers',
        'model' => Transfer::class,
    ],
    'wallet' => [
        'table' => 'wallets',
        'model' => Wallet::class,
        'creating' => [
            'decimal_places' => 0,
        ],
        'default' => [
            'name' => 'Default Wallet',
            'slug' => 'default',
            'meta' => ['currency' => 'Xu'],
        ],
    ],
];
