<?php

namespace App\Helpers;

use Exception;
use Illuminate\Support\Facades\Log;

class LogHelper
{
    public static function logError(Exception $e) {
        Log::error(sprintf(
            "\n========== EXCEPTION ==========\n" .
            "Tipo:     %s\n" .
            "Mensagem: %s\n" .
            "Código:   %s\n" .
            "Arquivo:  %s:%d\n" .
            "===============================\n",
            get_class($e),
            $e->getMessage(),
            $e->getCode(),
            $e->getFile(),
            $e->getLine()
        ));
    }
}
