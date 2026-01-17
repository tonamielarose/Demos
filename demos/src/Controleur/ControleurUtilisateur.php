<?php

namespace App\Demos\Controleur;

use App\Demos\Lib\ConnexionUtilisateur;
use App\Demos\Lib\MessageFlash;
use App\Demos\Lib\MotDePasse;
use App\Demos\Modele\DataObject\Utilisateur;
use App\Demos\Modele\Repository\InvitationGroupeRepository;
use App\Demos\Modele\Repository\UtilisateurRepository;
use DateMalformedStringException;
use DateTime;

class ControleurUtilisateur extends ControleurGenerique
{
    private UtilisateurRepository $utilisateurRepo;
    public function __construct(
        InvitationGroupeRepository $invitationGroupeRepo,
        UtilisateurRepository $utilisateurRepo,
    )
    {
        parent::__construct($invitationGroupeRepo);
        $this->utilisateurRepo = $utilisateurRepo;
    }

    public function connecter(): void
    {
        $login = self::obtenirParametreGet('login');
        $mdp = self::obtenirParametreGet('mdp');

        if ($login === null || $mdp === null) {
            MessageFlash::ajouter("danger", "Login et/ou mot de passe manquant");
            self::rediriger('utilisateur', 'afficherFormulaireConnexion');
        }

        $utilisateur = $this->utilisateurRepo->recupererParClePrimaire($login);

        if ($utilisateur === null) {
            MessageFlash::ajouter("danger", "Utilisateur inconnu.");
            self::rediriger('utilisateur', 'afficherFormulaireConnexion');
        }

        if ($utilisateur instanceof Utilisateur && MotDePasse::verifier($mdp, $utilisateur->getMdpHache())) {
            ConnexionUtilisateur::connecter($login);
            MessageFlash::ajouter("success", "Connexion réussie !");
            self::rediriger('accueil', 'afficherAccueil');
        } else {
            MessageFlash::ajouter("danger", "Login et/ou mot de passe incorrect.");
            self::rediriger('utilisateur', 'afficherFormulaireConnexion');
        }
    }


    private function recupererDonneesFormulaire(): array
    {
        $login = self::obtenirParametreGet('login');
        $email = self::obtenirParametreGet('email');
        $mdp = self::obtenirParametreGet('mdp');
        $mdp2 = self::obtenirParametreGet('mdp2');
        $nom = self::obtenirParametreGet('nom');
        $prenom = self::obtenirParametreGet('prenom');
        $dateNaissance = self::obtenirParametreGet('dateNaissance');
        $estAdmin = self::obtenirParametreGet('estAdmin') !== null ? 1 : 0;

        return [
            'login' => $login,
            'email' => $email,
            'mdp' => $mdp,
            'mdp2' => $mdp2,
            'nom' => $nom,
            'prenom' => $prenom,
            'dateNaissance' => $dateNaissance,
            'estAdmin' => $estAdmin
        ];
    }

    /**
     * @throws DateMalformedStringException
     */
    public function creer(): void
    {
        $donnees = self::recupererDonneesFormulaire();
        $login = $donnees['login'];
        $email = $donnees['email'];
        $mdp = $donnees['mdp'];
        $mdp2 = $donnees['mdp2'];
        $nom = $donnees['nom'];
        $prenom = $donnees['prenom'];
        $dateNaissanceStr = $donnees['dateNaissance'];
        $estAdmin = $donnees['estAdmin'];

        if ($login === null || $email === null || $mdp === null || $mdp2 === null || $nom === null || $prenom === null || $dateNaissanceStr === null) {
            MessageFlash::ajouter("warning", "Veuillez remplir tous les champs");
            self::rediriger('utilisateur', 'afficherFormulaireCreation');
        }

        $dateNaissance = new DateTime($dateNaissanceStr);
        $utilisateur = new Utilisateur($login, $email, MotDePasse::hacher($mdp), $nom, $prenom, $dateNaissance, $estAdmin);

        if ($mdp !== $mdp2) {
            MessageFlash::ajouter("warning", "Les mots de passes ne correspondent pas");
            self::afficherFormulaireCreation($utilisateur, $mdp, $mdp2);
        }

        $utilisateurExistant = $this->utilisateurRepo->recupererParClePrimaire($utilisateur->getLogin());
        if ($utilisateurExistant !== null) {
            MessageFlash::ajouter("warning", "Ce login est déjà utilisé");
            self::afficherFormulaireCreation($utilisateur, $mdp, $mdp2);
        }

        if ($utilisateur->getDateNaissance() > new DateTime()) {
            MessageFlash::ajouter("warning", "La date de naissance ne peut pas être dans le futur");
            self::afficherFormulaireCreation($utilisateur, $mdp, $mdp2);
        }

        $this->utilisateurRepo->ajouter($utilisateur);

        MessageFlash::ajouter("success", "L'utilisateur a bien été créé !");
        self::rediriger('utilisateur', 'afficherFormulaireConnexion', ['login' => $utilisateur->getLogin()]);
    }

    public function afficherDetail(): void
    {
        $login = self::obtenirParametreGet('login');

        if ($login === null) {
            MessageFlash::ajouter("warning", "Le login de l'utilisateur est manquant.");
            self::rediriger('accueil', 'afficherAccueil');
        }

        if (!ConnexionUtilisateur::estAdministrateur() && ConnexionUtilisateur::getLoginUtilisateurConnecte() !== $login) {
            MessageFlash::ajouter("danger", "Vous n'avez pas le droit d'accéder à ce profil.");
            self::rediriger('accueil', 'afficherAccueil');
        }

        $utilisateur = $this->utilisateurRepo->recupererParClePrimaire($login);

        if ($utilisateur === null) {
            MessageFlash::ajouter("warning", "L'utilisateur n'existe pas.");
            self::rediriger('accueil', 'afficherAccueil');
        }

        $titre = "Détail de " . htmlspecialchars($login);
        $cheminCorpsVue = "utilisateur/detail.php";

        self::afficherVue('/vueGenerale.php', [
            'utilisateur' => $utilisateur,
            'titre' => $titre,
            'cheminCorpsVue' => $cheminCorpsVue,
            'estAdmin' => ConnexionUtilisateur::estAdministrateur()
        ]);
    }

    public function afficherFormulaireCreation(?Utilisateur $utilisateur = null, string $mdp = '', string $mdp2 = ''): void
    {
        $titre = "Créer un nouvel utilisateur";
        $cheminCorpsVue = 'utilisateur/formulaire.php';

        self::afficherVue('vueGenerale.php', [
            'titre' => $titre,
            'cheminCorpsVue' => $cheminCorpsVue,
            'estAdmin' => ConnexionUtilisateur::estAdministrateur(),
            'utilisateur' => $utilisateur,
            'mdp' => $mdp,
            'mdp2' => $mdp2,
            'action' => 'creer',
            'titreFormulaire' => 'Créer un utilisateur'
        ]);
    }

    public function afficherFormulaireMiseAJour(): void
    {
        $login = self::obtenirParametreGet('login');

        if ($login === null) {
            MessageFlash::ajouter("warning", "Le login de l'utilisateur est manquant.");
            self::rediriger('utilisateur', 'afficherListe');
        }

        if (!ConnexionUtilisateur::estAdministrateur() && ConnexionUtilisateur::getLoginUtilisateurConnecte() != $login) {
            MessageFlash::ajouter("danger", "Vous n'avez pas le droit de modifier ce profil.");
            self::rediriger('accueil', 'afficherAccueil');
        }

        $utilisateur = $this->utilisateurRepo->recupererParClePrimaire($login);

        if ($utilisateur === null) {
            MessageFlash::ajouter("warning", "L'utilisateur n'existe pas.");
            self::rediriger('utilisateur', 'afficherListe');
        }

        $titre = "Modifier l'utilisateur";
        $cheminCorpsVue = 'utilisateur/formulaire.php';

        self::afficherVue('vueGenerale.php', [
            'titre' => $titre,
            'utilisateur' => $utilisateur,
            'cheminCorpsVue' => $cheminCorpsVue,
            'estAdmin' => ConnexionUtilisateur::estAdministrateur(),
            'action' => 'mettreAJour',
            'titreFormulaire' => 'Modifier l\'utilisateur'
        ]);
    }

    /**
     * @throws DateMalformedStringException
     */
    public function mettreAJour(): void
    {
        $donnees = self::recupererDonneesFormulaire();
        $login = $donnees['login'];
        $email = $donnees['email'];
        $mdp = $donnees['mdp'];
        $mdp2 = $donnees['mdp2'];
        $nom = $donnees['nom'];
        $prenom = $donnees['prenom'];
        $dateNaissanceStr = $donnees['dateNaissance'];
        $estAdmin = $donnees['estAdmin'];

        if ($login === null || $email === null || $mdp === null || $mdp2 === null || $nom === null || $prenom === null || $dateNaissanceStr === null) {
            MessageFlash::ajouter("warning", "Veuillez remplir tous les champs");
            self::rediriger('utilisateur', 'afficherListe');
        }

        $dateNaissance = new DateTime($dateNaissanceStr);
        $utilisateur = new Utilisateur($login, $email, MotDePasse::hacher($mdp), $nom, $prenom, $dateNaissance, $estAdmin);

        if (!ConnexionUtilisateur::estAdministrateur() && ConnexionUtilisateur::getLoginUtilisateurConnecte() != $utilisateur->getLogin()) {
            MessageFlash::ajouter("danger", "Vous n'avez pas le droit de modifier ce profil.");
            self::rediriger('accueil', 'afficherAccueil');
        }

        if ($mdp !== $mdp2) {
            MessageFlash::ajouter("warning", "Les mots de passes ne correspondent pas");
            $titre = "Modifier l'utilisateur";
            $cheminCorpsVue = 'utilisateur/formulaire.php';
            self::afficherVue('vueGenerale.php', [
                'titre' => $titre,
                'utilisateur' => $utilisateur,
                'cheminCorpsVue' => $cheminCorpsVue,
                'estAdmin' => ConnexionUtilisateur::estAdministrateur(),
                'mdp' => $mdp,
                'mdp2' => $mdp2,
                'action' => 'mettreAJour',
                'titreFormulaire' => 'Modifier l\'utilisateur'
            ]);
            return;
        }

        if ($utilisateur->getDateNaissance() > new DateTime()) {
            MessageFlash::ajouter("warning", "La date de naissance ne peut pas être dans le futur");
            $titre = "Modifier l'utilisateur";
            $cheminCorpsVue = 'utilisateur/formulaire.php';
            self::afficherVue('vueGenerale.php', [
                'titre' => $titre,
                'utilisateur' => $utilisateur,
                'cheminCorpsVue' => $cheminCorpsVue,
                'estAdmin' => ConnexionUtilisateur::estAdministrateur(),
                'mdp' => $mdp,
                'mdp2' => $mdp2,
                'action' => 'mettreAJour',
                'titreFormulaire' => 'Modifier l\'utilisateur'
            ]);
        }

        $this->utilisateurRepo->mettreAJour($utilisateur);

        MessageFlash::ajouter("success", "Utilisateur modifié !");
        self::rediriger('utilisateur', 'afficherDetail', ['login' => $utilisateur->getLogin()]);
    }

    public function supprimer(): void
    {
        $login = rawurldecode(self::obtenirParametreGet('login'));
        $this->utilisateurRepo->supprimer($login);

        MessageFlash::ajouter("success", "Utilisateur supprimé !");
        self::rediriger('utilisateur', 'afficherListe');
    }

    public function afficherFormulaireConnexion(): void
    {
        $titre = "Connexion";
        $cheminCorpsVue = 'utilisateur/formulaireConnexion.php';

        self::afficherVue('vueGenerale.php', [
            'titre' => $titre,
            'cheminCorpsVue' => $cheminCorpsVue,
        ]);
    }

    public function afficherListe(): void
    {
        if (ConnexionUtilisateur::estAdministrateur()) {
            $utilisateurs = $this->utilisateurRepo->recuperer();
            $titre = "Liste des utilisateurs";
            $cheminCorpsVue = 'utilisateur/liste.php';
            self::afficherVue('vueGenerale.php', [
                'titre' => $titre,
                'cheminCorpsVue' => $cheminCorpsVue,
                'utilisateurs' => $utilisateurs
            ]);
        } else {
            MessageFlash::ajouter("danger", "Vous devez être connecté à un compte d'administrateur pour accéder à cette page.");
            self::rediriger('accueil', 'afficherAccueil');
        }
    }

    public function deconnexion(): void
    {
        ConnexionUtilisateur::deconnecter();
        MessageFlash::ajouter("success", "Vous êtes déconnecté.");
        self::rediriger('accueil', 'afficherAccueil');
    }

}