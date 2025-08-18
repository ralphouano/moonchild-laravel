<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Security Configuration
    |--------------------------------------------------------------------------
    |
    | This file contains security-related configuration options for the application.
    | These settings help protect against common security vulnerabilities.
    |
    */

    'password' => [
        'min_length' => env('PASSWORD_MIN_LENGTH', 8),
        'require_uppercase' => env('PASSWORD_REQUIRE_UPPERCASE', true),
        'require_lowercase' => env('PASSWORD_REQUIRE_LOWERCASE', true),
        'require_numbers' => env('PASSWORD_REQUIRE_NUMBERS', true),
        'require_symbols' => env('PASSWORD_REQUIRE_SYMBOLS', true),
        'max_age_days' => env('PASSWORD_MAX_AGE_DAYS', 90),
    ],

    'session' => [
        'secure' => env('SESSION_SECURE', true),
        'http_only' => env('SESSION_HTTP_ONLY', true),
        'same_site' => env('SESSION_SAME_SITE', 'strict'),
        'lifetime' => env('SESSION_LIFETIME', 120),
        'expire_on_close' => env('SESSION_EXPIRE_ON_CLOSE', false),
    ],

    'rate_limiting' => [
        'auth' => [
            'attempts' => env('RATE_LIMIT_AUTH_ATTEMPTS', 5),
            'decay_minutes' => env('RATE_LIMIT_AUTH_DECAY', 15),
        ],
        'api' => [
            'requests_per_minute' => env('RATE_LIMIT_API_REQUESTS', 60),
        ],
        'admin' => [
            'requests_per_minute' => env('RATE_LIMIT_ADMIN_REQUESTS', 120),
        ],
    ],

    'file_uploads' => [
        'max_size' => env('FILE_UPLOAD_MAX_SIZE', 5120), // 5MB in KB
        'allowed_mimes' => [
            'images' => ['jpeg', 'png', 'jpg', 'webp'],
            'documents' => ['pdf', 'doc', 'docx', 'txt'],
        ],
        'secure_storage' => env('FILE_UPLOAD_SECURE_STORAGE', true),
        'scan_viruses' => env('FILE_UPLOAD_SCAN_VIRUSES', false),
    ],

    'csrf' => [
        'enabled' => env('CSRF_ENABLED', true),
        'except' => [
            // Add routes that should be excluded from CSRF protection
        ],
    ],

    'xss_protection' => [
        'enabled' => env('XSS_PROTECTION_ENABLED', true),
        'mode' => env('XSS_PROTECTION_MODE', 'block'),
    ],

    'content_security_policy' => [
        'enabled' => env('CSP_ENABLED', true),
        'report_only' => env('CSP_REPORT_ONLY', false),
        'report_uri' => env('CSP_REPORT_URI'),
    ],

    'headers' => [
        'x_frame_options' => env('X_FRAME_OPTIONS', 'DENY'),
        'x_content_type_options' => env('X_CONTENT_TYPE_OPTIONS', 'nosniff'),
        'referrer_policy' => env('REFERRER_POLICY', 'strict-origin-when-cross-origin'),
    ],

    'logging' => [
        'security_events' => env('LOG_SECURITY_EVENTS', true),
        'failed_logins' => env('LOG_FAILED_LOGINS', true),
        'suspicious_activity' => env('LOG_SUSPICIOUS_ACTIVITY', true),
    ],

    'monitoring' => [
        'failed_login_threshold' => env('FAILED_LOGIN_THRESHOLD', 5),
        'lockout_duration' => env('LOCKOUT_DURATION', 15), // minutes
        'suspicious_ip_threshold' => env('SUSPICIOUS_IP_THRESHOLD', 10),
    ],
];
