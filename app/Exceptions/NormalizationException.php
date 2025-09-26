<?php

namespace App\Exceptions;

use Exception;

class NormalizationException extends Exception
{
    public function __construct($message = 'Une ereeur interne est survenue durant la normalisation.')
    {
        parent::__construct($message, 422);
    }
}
