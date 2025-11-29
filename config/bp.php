<?php

return [
     // URL de base du frontend + /detail/ garanti
    'frontend_url' => rtrim(env('FRONTEND_URL', 'http://localhost:3000'), '/') . '/detail/',

    'mail_url'           => rtrim(env('MAIL_URL', 'http://localhost:3000'), '/') . '/mail-item/detail/',
    'tasks_url'          => rtrim(env('TASKS_URL', 'http://localhost:3000'), '/') . '/tasks/detail/',
    'mail_assignments_url' => rtrim(env('MAIL_ASSIGNMENTS_URL', 'http://localhost:3000'), '/') . '/assignments/detail/',

    // 'mail_url' => env('MAIL_URL', 'https://inov360.site-client.shop/mail-item/detail/'),
    // 'tasks_url' => env('TASKS_URL', 'https://inov360.site-client.shop/tasks/detail/'),

    'si_url_login' => env('SI_URL_LOGIN'),

    'emecef_api_token' => env('EMCEF_API_TOKEN'),

    'entreprise_ifu' => env('ENTERPRISE_IFU'),

    'emcef_invoice_api_url' => env('EMCEF_INVOICE_API_URL'),

    'mail_from_address' => env('MAIL_FROM_ADDRESS', 'not-reply@inov2b.com'),
    'mail_from_name' => env('MAIL_FROM_NAME', 'INOV\'360'),

];
