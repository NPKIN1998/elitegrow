<?php

return [
    'api_key' => env('SWIFTWALLET_API_KEY'),
    'endpoint' => env('SWIFTWALLET_ENDPOINT', 'https://swiftwallet.co.ke/pay-app-v2/payments.php'),
    'callback_url' => env('SWIFTWALLET_CALLBACK_URL' , 'https://0fb4e20b6453.ngrok-free.app/api/payments/swiftwallet/callback'),
    'channel_id' => env('SWIFTWALLET_CHANNEL_ID', '77') // Add your channel ID here
];

