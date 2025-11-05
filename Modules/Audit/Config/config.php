<?php

return [
    'name' => 'Audit',

    // Nom du journal dans activity_log.log_name
    'log_name' => 'models',

    // Quels événements logger ?
    'log_created'       => false, 
    'log_updated'       => true,
    'log_deleted'       => true,
    'log_force_deleted' => true,
    'log_restored'      => true,

    // Modèles à exclure (FQCN)
    'exclude_models' => [
        Spatie\Activitylog\Models\Activity::class,
        // \Modules\SomeModule\Entities\VeryChatty::class,
    ],

    // Colonnes masquées globalement
    'hidden_columns' => [
        'password',
        'remember_token',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'client_secret',
        'secret',
        'token',
        'access_token',
        'refresh_token',
    ],

];
