<?php

namespace App\Demos\Lib;

use App\Demos\Modele\HTTP\Session;

class MessageFlash
{
    // Les messages sont enregistrés en session associée à la clé suivante
    private static string $cleFlash = "_messagesFlash";

    /**
     * @param string $type "success", "info", "warning" ou "danger"
     * @param string $message
     */
    public static function ajouter(string $type, string $message): void
    {
        $session = Session::getInstance();
        $flashs = [];
        if ($session->contient(self::$cleFlash)) {
            $flashs = $session->lire(self::$cleFlash);
        }
        $flashs[$type][] = $message;
        $session->enregistrer(self::$cleFlash, $flashs);
    }

    public static function contientMessage(string $type): bool
    {
        $session = Session::getInstance();
        if (!$session->contient(self::$cleFlash)) {
            return false;
        }
        $flashs = $session->lire(self::$cleFlash);
        return isset($flashs[$type]) && !empty($flashs[$type]);
    }

    public static function lireMessages(string $type): array
    {
        $session = Session::getInstance();
        if (!$session->contient(self::$cleFlash)) {
            return [];
        }
        $flashs = $session->lire(self::$cleFlash);
        $messages = $flashs[$type] ?? [];
        
        unset($flashs[$type]);
        $session->enregistrer(self::$cleFlash, $flashs);

        return $messages;
    }

    public static function lireTousMessages(): array
    {
        $session = Session::getInstance();
        if (!$session->contient(self::$cleFlash)) {
            return [];
        }
        $flashs = $session->lire(self::$cleFlash);
        $session->supprimer(self::$cleFlash);
        return $flashs;
    }
}
