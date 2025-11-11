<?php

return [
    'holidays' => [
        // Jours fixes MM-JJ (indépendants de l’année)
        'fixed' => [
            '01-01', // Nouvel an
            '05-01', // Fête du Travail
            '08-01', // (ex: Fête nationale)
            '08-15', // Assomption
            '11-01', // Toussaint
            '12-25', // Noël
        ],

        // Activer/désactiver les jours fériés calculés autour de Pâques
        'movable' => [
            'easter_monday' => true,
            'ascension'     => true,
            'whit_monday'   => true,
        ],

        // Surcharges précises par année (ajouts ou retraits)
        'years' => [
            // Exemple :
            // 2025 => [
            //     '2025-01-10', // Fête spécifique locale
            //     '2025-04-10', // Aïd el-Fitr (à renseigner manuellement)
            //     '2025-06-17', // Aïd al-Adha (à renseigner manuellement)
            // ],
        ],
    ],
];
