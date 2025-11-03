<?php

return [
    'frontend_url' => env('FRONTEND_URL'),

    'mail_url' => env('MAIL_URL', 'https://inov360.site-client.shop/mail-item/detail/'),
    'tasks_url' => env('TASKS_URL', 'https://inov360.site-client.shop/tasks/detail/'),

    'mail_assignments_url' => env('MAIL_ASSIGNMENTS_URL', 'https://inov360.site-client.shop/assignments/detail/'),

    'si_url_login' => env('SI_URL_LOGIN'),

    'emecef_api_token' => env('EMCEF_API_TOKEN'),

    'entreprise_ifu' => env('ENTERPRISE_IFU'),

    'emcef_invoice_api_url' => env('EMCEF_INVOICE_API_URL'),

    'mail_from_address' => env('MAIL_FROM_ADDRESS', 'not-reply@inov2b.com'),
    'mail_from_name' => env('MAIL_FROM_NAME', 'INOV\'360'),

];
