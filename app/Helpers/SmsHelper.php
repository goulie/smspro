<?php

namespace App\Helpers;

class SmsHelper
{
    public static function formatSmsMessage($contact, $message): string
    {
        // 1. Remplacer les variables nom et prénom
        $message = str_replace('{fullname}', $contact->fullname, $message);

        // 2. Retirer les quotes extérieures '...' si elles existent
        $message = preg_replace("/^'(.*)'$/s", '$1', $message);

        // 3. Garder les vrais retours à la ligne pour l'API Orange
        $message = str_replace(["\r\n", "\r"], "\n", $message);

        return $message;
    }
}
