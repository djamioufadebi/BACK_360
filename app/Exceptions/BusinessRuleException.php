<?php

namespace App\Exceptions;

use Exception;

class BusinessRuleException extends Exception
{
    public function __construct($message = 'Une ereeur interne est survenue.')
    {
        parent::__construct($message, 422);
    }
}
