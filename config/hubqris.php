<?php

return [
    // mysifacenter.my.id (project "jasa") -- hub yang jadi satu-satunya partner GDC terdaftar;
    // aplikasi ini membuat/cek QRIS lewat API cabang hub, bukan langsung ke GDC.
    'base_url' => env('HUBQRIS_BASE_URL', 'https://mysifacenter.my.id'),
    'branch_code' => env('HUBQRIS_BRANCH_CODE', 'ERM'),
    'api_key' => env('HUBQRIS_API_KEY'),
    'qr_expiry_minutes' => (int) env('HUBQRIS_QR_EXPIRY_MINUTES', 15),
    // Hub menolak nominal di bawah ini (batas GDC).
    'min_amount' => (int) env('HUBQRIS_MIN_AMOUNT', 10000),
];
