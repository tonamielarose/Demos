<?php

namespace App\Demos\Lib;

use App\Demos\Modele\DataObject\Utilisateur;
use App\Demos\Modele\HTTP\Session;

class ConnexionUtilisateur
{
    // L'utilisateur connecté sera enregistré en session associé à la clé suivante
    private static string $cleConnexion = "_utilisateurConnecte";

    public static function connecter(string $loginUtilisateur): void
    {
        Session::getInstance()->enregistrer(self::$cleConnexion, $loginUtilisateur);
    }

    public static function estConnecte(): bool
    {
        return Session::getInstance()->contient(self::$cleConnexion);
    }

    public static function deconnecter(): void
    {
        Session::getInstance()->supprimer(self::$cleConnexion);
    }

    public static function getLoginUtilisateurConnecte(): ?string
    {
        return Session::getInstance()->lire(self::$cleConnexion);
    }

    public static function estAdministrateur(): bool
    {
        if (!self::estConnecte()) return false;

        $loginConnecte = self::getLoginUtilisateurConnecte();
        $utilisateur = Conteneur::getInstance()->recupererService('UtilisateurRepository')->recupererParClePrimaire($loginConnecte);

        return $utilisateur instanceof Utilisateur && $utilisateur->isAdmin();
    }
}