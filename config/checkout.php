<?php

return [
    'bank_transfer' => [
        'bank_name' => env('BANK_NAME', 'Bank of Ceylon'),
        'account_name' => env('BANK_ACCOUNT_NAME', 'Your Business Name'),
        'account_number' => env('BANK_ACCOUNT_NUMBER', '0000000000'),
        'branch' => env('BANK_BRANCH', 'Colombo'),
    ],
];
