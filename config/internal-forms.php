<?php

$allowedIps = array_values(array_filter(array_map(
    'trim',
    explode(',', (string) env('INTERNAL_FORMS_ALLOWED_IPS', '')),
)));

$rateWindow = (int) env('INTERNAL_FORM_RATE_WINDOW', 3600);

return [
    // Optional defence-in-depth. Empty means the secret link is the only gate.
    'allowed_ips' => $allowedIps,

    'forms' => [
        'complaint' => [
            'rate_limit' => (int) env('INTERNAL_COMPLAINT_RATE_LIMIT', 20),
            'rate_window' => $rateWindow,
            'min_fill_seconds' => (int) env('INTERNAL_FORM_MIN_FILL_SECONDS', 2),
        ],
        'atk' => [
            'rate_limit' => (int) env('INTERNAL_ATK_RATE_LIMIT', 30),
            'rate_window' => $rateWindow,
            'min_fill_seconds' => (int) env('INTERNAL_FORM_MIN_FILL_SECONDS', 2),
            'max_quantity' => (int) env('INTERNAL_ATK_MAX_QUANTITY', 20),
            'daily_public_quantity_cap' => (int) env('INTERNAL_ATK_DAILY_PUBLIC_QUANTITY_CAP', 0),
        ],
    ],
];
