<?php

return [

    /*
    |--------------------------------------------------------------------------
    | ChatBot Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for WhatsApp ChatBot system
    |
    */

    'enabled' => env('CHATBOT_ENABLED', true),
    'default_response' => env('CHATBOT_DEFAULT_RESPONSE', 'Terima kasih telah menghubungi kami. Tim kami akan segera merespons.'),
    'session_timeout' => env('CHATBOT_SESSION_TIMEOUT', 30), // minutes
    
    /*
    |--------------------------------------------------------------------------
    | Bot Settings
    |--------------------------------------------------------------------------
    |
    | General bot behavior settings
    |
    */
    
    'bot_settings' => [
        'max_retries' => env('CHATBOT_MAX_RETRIES', 3),
        'response_delay' => env('CHATBOT_RESPONSE_DELAY', 1), // seconds
        'auto_reset_session' => env('CHATBOT_AUTO_RESET_SESSION', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | Menu Configuration
    |--------------------------------------------------------------------------
    |
    | ChatBot menu structure and commands
    |
    */
    
    'menu' => [
        'main_commands' => [
            'MENU', 'HELP', 'BANTUAN'
        ],
        'status_commands' => [
            'STATUS', 'CEK', 'INFO'
        ],
        'tracking_commands' => [
            'TRACK', 'LACAK', 'POSISI'
        ],
        'violation_commands' => [
            'PELANGGARAN', 'VIOLATION', 'ALERT'
        ],
        'stop_reason_commands' => [
            'ALASAN', 'REASON', 'BERHENTI'
        ],
        'confirmation_commands' => [
            'KONFIRMASI', 'CONFIRM', 'YA'
        ],
        'cancel_commands' => [
            'BATAL', 'CANCEL', 'TIDAK'
        ],
        'info_commands' => [
            'INFO', 'BANTUAN', 'HELP'
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Message Templates
    |--------------------------------------------------------------------------
    |
    | Predefined message templates for different responses
    |
    */
    
    'templates' => [
        'welcome' => '🚌 *SELAMAT DATANG DI BIS CHATBOT*\n\nSilakan pilih menu yang tersedia:\n\n1️⃣ *STATUS* - Cek status bus\n2️⃣ *TRACK* - Lacak posisi bus\n3️⃣ *PELANGGARAN* - Lihat pelanggaran\n4️⃣ *ALASAN* - Daftar alasan berhenti\n5️⃣ *INFO* - Informasi sistem\n\nKetik *MENU* untuk kembali ke menu utama.',
        
        'error' => '❌ *TERJADI KESALAHAN*\n\nMaaf, terjadi kesalahan dalam sistem.\nSilakan coba lagi nanti atau hubungi administrator.\n\nKetik *MENU* untuk kembali ke menu utama.',
        
        'unknown_command' => '🤖 *BOT TIDAK MEMAHAMI*\n\nPesan tidak dikenali. Silakan gunakan menu yang tersedia:\n\n• *MENU* - Tampilkan menu utama\n• *HELP* - Bantuan\n• *STATUS* - Cek status bus\n• *TRACK* - Lacak posisi bus\n• *PELANGGARAN* - Lihat pelanggaran\n• *ALASAN* - Daftar alasan berhenti\n• *INFO* - Informasi sistem',
        
        'confirmation' => '✅ *KONFIRMASI DITERIMA*\n\nTerima kasih telah mengkonfirmasi alasan berhenti.\nTim kami akan mencatat konfirmasi Anda.\n\nKetik *MENU* untuk kembali ke menu utama.',
        
        'cancelled' => '❌ *KONFIRMASI DIBATALKAN*\n\nKonfirmasi alasan berhenti telah dibatalkan.\nSilakan hubungi supervisor untuk informasi lebih lanjut.\n\nKetik *MENU* untuk kembali ke menu utama.',
    ],

    /*
    |--------------------------------------------------------------------------
    | Contact Information
    |--------------------------------------------------------------------------
    |
    | Contact details for support
    |
    */
    
    'contact' => [
        'call_center' => env('CHATBOT_CALL_CENTER', '0804-1-500-500'),
        'email' => env('CHATBOT_EMAIL', 'support@bis-monitoring.com'),
        'website' => env('CHATBOT_WEBSITE', 'https://bis-monitoring.com'),
    ],

];
