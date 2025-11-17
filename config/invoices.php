<?php

// config/invoices.php

return [
    /*
    |--------------------------------------------------------------------------
    | Case Sensitive Company Matching
    |--------------------------------------------------------------------------
    |
    | This setting determines whether company name matching should be
    | case-sensitive when extracting company names from PDF filenames.
    |
    | true = Exact case match required (e.g., "AcmeCorp" != "acmecorp")
    | false = Case-insensitive match (e.g., "AcmeCorp" == "acmecorp")
    |
    */
    'case_sensitive_matching' => env('INVOICE_CASE_SENSITIVE_MATCHING', true),

    /*
    |--------------------------------------------------------------------------
    | File Upload Settings
    |--------------------------------------------------------------------------
    |
    | Configuration for file upload limits and storage.
    |
    */
    'upload' => [
        'max_size_mb' => env('INVOICE_MAX_SIZE_MB', 10),
        'allowed_extensions' => ['pdf'],
        'storage_disk' => env('INVOICE_STORAGE_DISK', 'public'),
        'storage_path' => 'invoices',
    ],

    /*
    |--------------------------------------------------------------------------
    | Email Settings
    |--------------------------------------------------------------------------
    |
    | Configuration for invoice email sending.
    |
    */
    'email' => [
        'subject' => env('INVOICE_EMAIL_SUBJECT', 'Your Invoice from ' . config('app.name')),
        'from_name' => env('INVOICE_FROM_NAME', config('app.name')),
        'from_email' => env('INVOICE_FROM_EMAIL', config('mail.from.address')),
    ],

    /*
    |--------------------------------------------------------------------------
    | Display Settings
    |--------------------------------------------------------------------------
    |
    | Configuration for the admin interface display.
    |
    */
    'display' => [
        'recent_invoices_limit' => 20,
        'enable_retry_button' => true,
        'enable_case_sensitivity_toggle' => env('INVOICE_ENABLE_CASE_TOGGLE', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | Filename Processing
    |--------------------------------------------------------------------------
    |
    | Configuration for how company names are extracted from filenames.
    |
    */
    'filename_processing' => [
        'remove_extensions' => ['.pdf', '.PDF'],
        'replace_separators' => [
            '_' => ' ',
            '-' => ' ',
            '.' => ' ',
        ],
        'trim_whitespace' => true,
    ],
];