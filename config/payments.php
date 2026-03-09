<?php

return [
    'default' => env('PAYMENTS_DEFAULT_GATEWAY', 'swiftwallet'),
  
    'gateways' => [
        'swiftwallet' => App\Services\Payments\Gateways\SwiftWalletGateway::class,
        'payhero' => App\Services\Payments\Gateways\PayHeroGateway::class,
        'mpay' => App\Services\Payments\Gateways\MpayGateway::class,
    ],
];
