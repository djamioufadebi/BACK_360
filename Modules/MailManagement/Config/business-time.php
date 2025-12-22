<?php

return [
    'monday'    => ['08:00-13:00', '15:00-18:00'],
    'tuesday'   => ['08:00-13:00', '15:00-18:00'],
    'wednesday' => ['08:00-13:00', '15:00-18:00'],
    'thursday'  => ['08:00-13:00', '15:00-18:00'],
    'friday'    => ['08:00-13:00', '15:00-18:00'],
    'saturday'  => ['09:00-13:00'],
    'sunday'    => [],

    'exceptions' => [
        '01-01' => [], // Jour de l'an (récurrent)
        '01-10' => [], // Fête du Vodoun (récurrent)
        '05-01' => [], // Fête du travail
        '08-01' => [], // Fête nationale
        '08-15' => [], // Assomption
        '11-01' => [], // Toussaint
        '12-25' => [], // Noël
        '2025-04-21' => [], // Lundi de Pâques
        '2025-06-09' => [], // Lundi de Pentecôte
        '2025-06-06' => [], // Tabaski (approximatif, à ajuster)
    ],
];