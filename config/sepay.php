<?php

return [
    'account_number' => env('SEPAY_ACCOUNT_NUMBER', ''),
    'bank_code' => env('SEPAY_BANK_CODE', ''),
    'qr_base_url' => env('SEPAY_QR_BASE_URL', 'https://qr.sepay.vn/img'),
    'qr_template' => env('SEPAY_QR_TEMPLATE', 'print'),
    'qr_download' => env('SEPAY_QR_DOWNLOAD', '0'),
    'webhook_secret' => env('SEPAY_WEBHOOK_SECRET'),
];
