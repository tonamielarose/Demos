<?php

namespace App\Demos\Controleur;

use App\Demos\Lib\ConnexionUtilisateur;
use App\Demos\Modele\Repository\InvitationGroupeRepository;

class ControleurGenerique
{
    protected InvitationGroupeRepository $invitationGroupeRepo;

    public function __construct(InvitationGroupeRepository $invitationGroupeRepo)
    {
        $this->invitationGroupeRepo = $invitationGroupeRepo;
    }

    /**
     * Charge et affiche une vue avec les paramètres fournis
     */
    protected function afficherVue(string $cheminVue, array $parametres = []): void
    {
        if (ConnexionUtilisateur::estConnecte()) {
            $login = ConnexionUtilisateur::getLoginUtilisateurConnecte();
            $parametres['nbInvitationsGlobale'] = count($this->invitationGroupeRepo->recupererGroupesInvitant($login));
        }

        extract($parametres); // Crée des variables à partir du tableau
        require __DIR__ . "/../vue/$cheminVue";
    }

    /**
     * Affiche une page d'erreur
     */
    public function afficherErreur(string $messageErreur = "Une erreur est survenue.", string $controleur = "question", string $action = "afficherListe"): void
    {
        $titre = "Erreur";
        $cheminCorpsVue = 'generique/erreur.php';
        self::afficherVue('vueGenerale.php', [
            'titre' => $titre,
            'messageErreur' => $messageErreur,
            'cheminCorpsVue' => $cheminCorpsVue,
            'urlRetour' => "?controleur=$controleur&action=$action"
        ]);
    }

    /**
     * Récupère un paramètre GET en toute sécurité
     */
    protected function obtenirParametreGet(string $nom): ?string
    {
        return $_GET[$nom] ?? null;
    }

    /**
     * Récupère un paramètre POST en toute sécurité
     */
    protected function obtenirParametrePost(string $nom): ?string
    {
        return $_POST[$nom] ?? null;
    }


    public function redirigerVersURL(string $url): void
    {
        header("Location: $url");
        exit();
    }


    public function rediriger(string $controleur = "", string $action = "", array $query = []): void
    {
        $tableauQueryString = [];
        if ($action != "") {
            $tableauQueryString[] = "action=$action";
        }
        if ($controleur != "") {
            $tableauQueryString[] = "controleur=$controleur";
        }
        foreach ($query as $name => $value) {
            $valueURL = rawurlencode($value);
            $tableauQueryString[] = "$name=$valueURL";
        }
        $queryString = !empty($tableauQueryString) ? ("?" . join("&", $tableauQueryString)) : "";
        $url = "index.php" . $queryString;
        self::redirigerVersURL($url);
    }
}
