<?php

return [
    // fake = simulasi (development), live = Midtrans (GoPay) + Xendit (DANA)
    'driver' => env('PAYMENT_DRIVER', 'fake'),

    'midtrans' => [
        'server_key' => env('MIDTRANS_SERVER_KEY'),
        'production' => env('MIDTRANS_PRODUCTION', false),
    ],

    'xendit' => [
        'secret_key'     => env('XENDIT_SECRET_KEY'),
        'callback_token' => env('XENDIT_CALLBACK_TOKEN'),
    ],
];
