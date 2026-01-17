<?php

namespace App\Demos\Controleur;

use App\Demos\Lib\ConnexionUtilisateur;
use App\Demos\Lib\MessageFlash;
use App\Demos\Modele\DataObject\AssocierGroupe;
use App\Demos\Modele\DataObject\Groupe;
use App\Demos\Modele\DataObject\InvitationGroupe;
use App\Demos\Modele\DataObject\Utilisateur;
use App\Demos\Modele\Repository\AssocierGroupeRepository;
use App\Demos\Modele\Repository\GroupeRepository;
use App\Demos\Modele\Repository\InvitationGroupeRepository;
use App\Demos\Modele\Repository\UtilisateurRepository;
use DateMalformedStringException;

class ControleurGroupe extends ControleurGenerique
{
    private GroupeRepository $groupeRepo;
    private AssocierGroupeRepository $associerGroupeRepo;
    private UtilisateurRepository $utilisateurRepo;

    public function __construct(
        InvitationGroupeRepository $repoInvitationGroupe,
        GroupeRepository           $groupeRepo,
        AssocierGroupeRepository   $associerGroupeRepo,
        UtilisateurRepository      $utilisateurRepo,
    )
    {
        parent::__construct($repoInvitationGroupe);
        $this->groupeRepo = $groupeRepo;
        $this->associerGroupeRepo = $associerGroupeRepo;
        $this->utilisateurRepo = $utilisateurRepo;
    }

    public function afficherListe(): void
    {
        if (!ConnexionUtilisateur::estConnecte()) {
            MessageFlash::ajouter("warning", "Vous devez être connecté pour accéder aux groupes.");
            self::rediriger('utilisateur', 'afficherFormulaireConnexion');
        }

        $groupes = $this->groupeRepo->recuperer();

        $titre = "Liste des groupes";
        $cheminCorpsVue = 'groupe/liste.php';

        $estMembre = [];
        $nomsChefs = [];
        $login = ConnexionUtilisateur::getLoginUtilisateurConnecte();

        $idsGroupesMembre = $this->associerGroupeRepo->recupererIdGroupesMembre($login);
        foreach ($groupes as $g) {
            $estMembre[$g->getIdGroupe()] = in_array($g->getIdGroupe(), $idsGroupesMembre);
        }

        $loginsChefs = array_unique(array_map(fn($g) => $g->getChef()->getLogin(), $groupes));
        $chefs = $this->utilisateurRepo->recupererParClePrimaires(array_values($loginsChefs));
        foreach ($chefs as $chef) {
            if ($chef) {
                 $nomsChefs[$chef->getLogin()] = $chef->getPrenom() . ' ' . $chef->getNom();
            }
        }
        foreach ($loginsChefs as $l) {
            if (!isset($nomsChefs[$l])) {
                $nomsChefs[$l] = $l;
            }
        }

        $nbInvitations = count($this->invitationGroupeRepo->recupererGroupesInvitant($login));

        self::afficherVue('vueGenerale.php', ['titre' => $titre, 'cheminCorpsVue' => $cheminCorpsVue, 'groupes' => $groupes, 'estMembre' => $estMembre, 'nomsChefs' => $nomsChefs, 'estAdmin' => ConnexionUtilisateur::estAdministrateur(), 'nbInvitations' => $nbInvitations]);
    }

    public function afficherFormulaireCreation(?Groupe $groupe = null): void
    {
        if (!ConnexionUtilisateur::estConnecte()) {
            MessageFlash::ajouter("warning", "Vous devez être connecté pour créer un groupe.");
            self::rediriger('utilisateur', 'afficherFormulaireConnexion');
        }

        $titre = "Créer un nouveau groupe";
        $cheminCorpsVue = 'groupe/formulaire.php';

        self::afficherVue('vueGenerale.php', ['titre' => $titre, 'cheminCorpsVue' => $cheminCorpsVue, 'groupe' => $groupe, 'action' => 'creer']);
    }

    public function afficherFormulaireModification(): void
    {
        if (!ConnexionUtilisateur::estConnecte()) {
            MessageFlash::ajouter("warning", "Vous devez être connecté pour modifier un groupe.");
            self::rediriger('utilisateur', 'afficherFormulaireConnexion');
        }

        $idGroupe = self::obtenirParametreGet('idGroupe');
        $groupe = $this->groupeRepo->recupererParClePrimaire($idGroupe);

        if (!$groupe) {
            MessageFlash::ajouter("danger", "Groupe introuvable.");
            self::rediriger('groupe', 'afficherListe');
        }

        /** @var Groupe $groupe */
        if ($groupe->getChef()->getLogin() !== ConnexionUtilisateur::getLoginUtilisateurConnecte()) {
            MessageFlash::ajouter("danger", "Seul le chef du groupe peut le modifier.");
            self::rediriger('groupe', 'afficherDetail', ['idGroupe' => $idGroupe]);
        }

        self::afficherVue('vueGenerale.php', ['titre' => "Modifier le groupe", 'cheminCorpsVue' => 'groupe/formulaire.php', 'groupe' => $groupe, 'action' => 'metAJour']);
    }

    public function creer(): void
    {
        if (!ConnexionUtilisateur::estConnecte()) {
            self::rediriger('utilisateur', 'afficherFormulaireConnexion');
        }

        $nomGroupe = self::obtenirParametreGet('nomGroupe');
        $description = self::obtenirParametreGet('description');
        $estOuvert = self::obtenirParametreGet('estOuvert') === '1';

        if (empty($nomGroupe)) {
            MessageFlash::ajouter("warning", "Nom du groupe manquant.");
            self::afficherFormulaireCreation();
            return;
        }

        $loginChef = ConnexionUtilisateur::getLoginUtilisateurConnecte();
        $chef = $this->utilisateurRepo->recupererParClePrimaire($loginChef);
        /** @var Utilisateur $chef */
        $groupe = new Groupe(null, $nomGroupe, $description, $chef, $estOuvert);

        $this->groupeRepo->ajouter($groupe);

        $groupesTrouves = $this->groupeRepo->recupererParColonnes(['nomGroupe' => $nomGroupe, 'loginChef' => $loginChef]);
        $groupeCree = end($groupesTrouves);

        if ($groupeCree) {
            $assoc = new AssocierGroupe($groupeCree, $chef);
            $this->associerGroupeRepo->ajouter($assoc);

            MessageFlash::ajouter("success", "Groupe créé avec succès !");
            self::rediriger('groupe', 'afficherDetail', ['idGroupe' => $groupeCree->getIdGroupe()]);
        } else {
            MessageFlash::ajouter("danger", "Erreur lors de la récupération du groupe créé.");
            self::rediriger('groupe', 'afficherListe');
        }
    }

    /**
     * @throws DateMalformedStringException
     */
    public function afficherDetail(): void
    {
        if (!ConnexionUtilisateur::estConnecte()) {
            self::rediriger('utilisateur', 'afficherFormulaireConnexion');
        }

        $idGroupe = self::obtenirParametreGet('idGroupe');
        if (!$idGroupe) {
            self::rediriger('groupe', 'afficherListe');
        }

        $groupe = $this->groupeRepo->recupererParClePrimaire($idGroupe);
        if (!$groupe) {
            MessageFlash::ajouter("warning", "Groupe inconnu.");
            self::rediriger('groupe', 'afficherListe');
        }
        /** @var Groupe $groupe */

        $membres = $this->associerGroupeRepo->recupererMembres($idGroupe);
        $loginConnecte = ConnexionUtilisateur::getLoginUtilisateurConnecte();
        $estMembre = $this->associerGroupeRepo->estMembre($idGroupe, $loginConnecte);
        $chef = $groupe->getChef();

        self::afficherVue('vueGenerale.php', ['titre' => "Détail du groupe " . $groupe->getNomGroupe(), 'cheminCorpsVue' => 'groupe/detail.php', 'groupe' => $groupe, 'membres' => $membres, 'estMembre' => $estMembre, 'chef' => $chef, 'estAdmin' => ConnexionUtilisateur::estAdministrateur()]);
    }


    public function rejoindre(): void
    {
        if (!ConnexionUtilisateur::estConnecte()) {
            MessageFlash::ajouter("warning", "Vous devez être connecté pour rejoindre un groupe.");
            self::rediriger('utilisateur', 'afficherFormulaireConnexion');
        }

        $idGroupe = self::obtenirParametreGet('idGroupe');
        $groupe = $this->groupeRepo->recupererParClePrimaire($idGroupe);

        if (!$groupe) {
            MessageFlash::ajouter("danger", "Groupe inexistant.");
            self::rediriger('groupe', 'afficherListe');
        }
        /** @var Groupe $groupe */

        if (!$groupe->estOuvert()) {
            MessageFlash::ajouter("danger", "Ce groupe est fermé et ne peut être rejoint librement.");
            self::rediriger('groupe', 'afficherDetail', ['idGroupe' => $idGroupe]);
        }

        $login = ConnexionUtilisateur::getLoginUtilisateurConnecte();

        if ($this->associerGroupeRepo->estMembre($idGroupe, $login)) {
            MessageFlash::ajouter("warning", "Vous êtes déjà membre de ce groupe.");
        } else {
            $utilisateur = $this->utilisateurRepo->recupererParClePrimaire($login);
            if ($utilisateur !== null) {
                /** @var Utilisateur $utilisateur */
                $assoc = new AssocierGroupe($groupe, $utilisateur);
                $this->associerGroupeRepo->ajouter($assoc);
                MessageFlash::ajouter("success", "Vous avez rejoint le groupe !");
            } else {
                MessageFlash::ajouter("danger", "Utilisateur inconnu.");
            }
        }

        self::rediriger('groupe', 'afficherDetail', ['idGroupe' => $idGroupe]);
    }


    public function quitter(): void
    {

        if (!ConnexionUtilisateur::estConnecte()) {
            self::rediriger('utilisateur', 'afficherFormulaireConnexion');
        }

        $idGroupe = self::obtenirParametreGet('idGroupe');
        $groupe = $this->groupeRepo->recupererParClePrimaire($idGroupe);

        /** @var Groupe $groupe */
        if (!$groupe) {
            MessageFlash::ajouter("danger", "Groupe introuvable.");
            self::rediriger('groupe', 'afficherListe');
        }

        $login = ConnexionUtilisateur::getLoginUtilisateurConnecte();

        if ($groupe->getChef()->getLogin() === $login) {
            MessageFlash::ajouter("warning", "Le chef ne peut pas quitter le groupe. Vous devez le supprimer ou transférer les droits (non implémenté).");
            self::rediriger('groupe', 'afficherDetail', ['idGroupe' => $idGroupe]);
        }

        if ($this->associerGroupeRepo->supprimerMembre($idGroupe, $login)) {
            MessageFlash::ajouter("success", "Vous avez quitté le groupe.");
        } else {
            MessageFlash::ajouter("warning", "Vous n'étiez pas membre de ce groupe.");
        }

        self::rediriger('groupe', 'afficherListe');
    }


    public function supprimer(): void
    {
        if (!ConnexionUtilisateur::estConnecte()) {
            self::rediriger('utilisateur', 'afficherFormulaireConnexion');
        }

        $idGroupe = self::obtenirParametreGet('idGroupe');
        $groupe = $this->groupeRepo->recupererParClePrimaire($idGroupe);

        /** @var Groupe $groupe */
        if (!$groupe) {
            MessageFlash::ajouter("danger", "Groupe introuvable.");
            self::rediriger('groupe', 'afficherListe');
        }

        $login = ConnexionUtilisateur::getLoginUtilisateurConnecte();

        if ($groupe->getChef()->getLogin() !== $login && !ConnexionUtilisateur::estAdministrateur()) {
            MessageFlash::ajouter("danger", "Seul le chef du groupe ou un administrateur peut le supprimer.");
            self::rediriger('groupe', 'afficherDetail', ['idGroupe' => $idGroupe]);
        }

        $this->groupeRepo->supprimer($idGroupe);
        MessageFlash::ajouter("success", "Le groupe a été supprimé !");
        self::rediriger('groupe', 'afficherListe');
    }


    public function metAJour(): void
    {
        if (!ConnexionUtilisateur::estConnecte()) {
            self::rediriger('utilisateur', 'afficherFormulaireConnexion');
        }

        $idGroupe = self::obtenirParametreGet('idGroupe');
        $nomGroupe = self::obtenirParametreGet('nomGroupe');
        $description = self::obtenirParametreGet('description');
        $estOuvert = self::obtenirParametreGet('estOuvert') === '1';

        $groupe = $this->groupeRepo->recupererParClePrimaire($idGroupe);

        /** @var Groupe $groupe */
        if (!$groupe) {
            MessageFlash::ajouter("danger", "Groupe introuvable.");
            self::rediriger('groupe', 'afficherListe');
        }

        if ($groupe->getChef()->getLogin() !== ConnexionUtilisateur::getLoginUtilisateurConnecte()) {
            MessageFlash::ajouter("danger", "Seul le chef peut modifier le groupe.");
            self::rediriger('groupe', 'afficherDetail', ['idGroupe' => $idGroupe]);
        }

        $groupe->setNomGroupe($nomGroupe);
        $groupe->setDescription($description);
        $groupe->setEstOuvert($estOuvert);

        $this->groupeRepo->mettreAJour($groupe);

        MessageFlash::ajouter("success", "Groupe mis à jour !");
        self::rediriger('groupe', 'afficherDetail', ['idGroupe' => $idGroupe]);
    }

    /**
     * @throws DateMalformedStringException
     */
    public function afficherFormulaireInvitation(): void
    {
        if (!ConnexionUtilisateur::estConnecte()) {
            self::rediriger('utilisateur', 'afficherFormulaireConnexion');
        }

        $idGroupe = self::obtenirParametreGet('idGroupe');
        $groupe = $this->groupeRepo->recupererParClePrimaire($idGroupe);

        if (!$groupe) {
            MessageFlash::ajouter("danger", "Groupe introuvable.");
            self::rediriger('groupe', 'afficherListe');
        }

        /** @var Groupe $groupe */
        if ($groupe->getChef()->getLogin() !== ConnexionUtilisateur::getLoginUtilisateurConnecte()) {
            MessageFlash::ajouter("danger", "Seul le chef peut inviter des membres.");
            self::rediriger('groupe', 'afficherDetail', ['idGroupe' => $idGroupe]);
        }

        $tousUtilisateurs = $this->utilisateurRepo->recuperer();

        $membres = $this->associerGroupeRepo->recupererMembres($idGroupe);
        $loginsMembres = array_map(fn($u) => trim($u->getLogin()), $membres);

        $invitations = $this->invitationGroupeRepo->recupererInvitationsPourGroupe($idGroupe);
        $loginsInvites = array_map(fn($i) => $i->getUtilisateur()->getLogin(), $invitations);

        $candidats = array_filter($tousUtilisateurs, function ($u) use ($loginsMembres) {
            return !in_array(trim($u->getLogin()), $loginsMembres);
        });


        self::afficherVue('vueGenerale.php', ['titre' => "Inviter des membres", 'cheminCorpsVue' => 'groupe/inviter.php', 'groupe' => $groupe, 'candidats' => $candidats, 'loginsInvites' => $loginsInvites]);
    }


    public function inviter(): void
    {
        if (!ConnexionUtilisateur::estConnecte()) {
            MessageFlash::ajouter("warning", "Connectez-vous pour inviter des membres.");
            self::rediriger('utilisateur', 'afficherFormulaireConnexion');
        }

        $idGroupe = $_POST['idGroupe'] ?? null;
        $loginUtilisateur = $_POST['loginUtilisateur'] ?? null;

        if (!$idGroupe || !$loginUtilisateur) {
            MessageFlash::ajouter("danger", "Paramètres manquants.");
            self::rediriger('groupe', 'afficherListe');
        }

        $groupe = $this->groupeRepo->recupererParClePrimaire($idGroupe);
        /** @var Groupe|null $groupe */
        if (!$groupe || $groupe->getChef()->getLogin() !== ConnexionUtilisateur::getLoginUtilisateurConnecte()) {
            MessageFlash::ajouter("danger", "Vous n'êtes pas autorisé à inviter des membres dans ce groupe.");
            self::rediriger('groupe', 'afficherDetail', ['idGroupe' => $idGroupe]);
        }

        if ($this->associerGroupeRepo->estMembre($idGroupe, $loginUtilisateur)) {
            MessageFlash::ajouter("warning", "Cet utilisateur est déjà membre du groupe.");
            self::rediriger('groupe', 'afficherFormulaireInvitation', ['idGroupe' => $idGroupe]);
        }

        if ($this->invitationGroupeRepo->recupererInvitation($idGroupe, $loginUtilisateur)) {
            MessageFlash::ajouter("warning", "Cet utilisateur a déjà été invité.");
            self::rediriger('groupe', 'afficherFormulaireInvitation', ['idGroupe' => $idGroupe]);
        }

        $utilisateur = $this->utilisateurRepo->recupererParClePrimaire($loginUtilisateur);
        /** @var Utilisateur $utilisateur */
        if ($utilisateur === null) {
             MessageFlash::ajouter("danger", "Utilisateur introuvable.");
             self::rediriger('groupe', 'afficherFormulaireInvitation', ['idGroupe' => $idGroupe]);
        }
        $invitation = new InvitationGroupe($groupe, $utilisateur);
        $this->invitationGroupeRepo->ajouter($invitation);

        MessageFlash::ajouter("success", "Invitation envoyée avec succès !");
        self::rediriger('groupe', 'afficherFormulaireInvitation', ['idGroupe' => $idGroupe]);
    }

    public function afficherMesInvitations(): void
    {
        if (!ConnexionUtilisateur::estConnecte()) {
            self::rediriger('utilisateur', 'afficherFormulaireConnexion');
        }

        $login = ConnexionUtilisateur::getLoginUtilisateurConnecte();
        $groupesInvitant = $this->invitationGroupeRepo->recupererGroupesInvitant($login);

        $nomsChefs = [];
        $loginsChefs = array_unique(array_map(fn($g) => $g->getChef()->getLogin(), $groupesInvitant));
        $chefs = $this->utilisateurRepo->recupererParClePrimaires(array_values($loginsChefs));
        foreach ($chefs as $chef) {
            if ($chef) {
                 $nomsChefs[$chef->getLogin()] = $chef->getPrenom() . ' ' . $chef->getNom();
            }
        }
        foreach ($loginsChefs as $l) {
            if (!isset($nomsChefs[$l])) {
                $nomsChefs[$l] = $l;
            }
        }

        self::afficherVue('vueGenerale.php', ['titre' => "Mes invitations", 'cheminCorpsVue' => 'groupe/mesInvitations.php', 'groupes' => $groupesInvitant, 'nomsChefs' => $nomsChefs]);
    }


    public function accepterInvitation(): void
    {
        if (!ConnexionUtilisateur::estConnecte()) {
            self::rediriger('utilisateur', 'afficherFormulaireConnexion');
        }

        $idGroupe = self::obtenirParametreGet('idGroupe');
        $login = ConnexionUtilisateur::getLoginUtilisateurConnecte();

        if (!$this->invitationGroupeRepo->recupererInvitation($idGroupe, $login)) {
            MessageFlash::ajouter("warning", "Invitation introuvable.");
            self::rediriger('groupe', 'afficherMesInvitations');
        }

        $groupe = $this->groupeRepo->recupererParClePrimaire($idGroupe);
        $utilisateur = $this->utilisateurRepo->recupererParClePrimaire($login);

        if ($groupe && $utilisateur) {
            /**
             * @var Groupe $groupe
             * @var Utilisateur $utilisateur
             */
            $this->associerGroupeRepo->ajouter(new AssocierGroupe($groupe, $utilisateur));
            $this->invitationGroupeRepo->supprimerInvitation($idGroupe, $login);

            MessageFlash::ajouter("success", "Vous avez rejoint le groupe !");
        } else {
             MessageFlash::ajouter("danger", "Groupe ou utilisateur introuvable.");
        }
        self::rediriger('groupe', 'afficherDetail', ['idGroupe' => $idGroupe]);
    }


    public function refuserInvitation(): void
    {
        if (!ConnexionUtilisateur::estConnecte()) {
            self::rediriger('utilisateur', 'afficherFormulaireConnexion');
        }

        $idGroupe = self::obtenirParametreGet('idGroupe');
        $login = ConnexionUtilisateur::getLoginUtilisateurConnecte();

        if ($this->invitationGroupeRepo->supprimerInvitation($idGroupe, $login)) {
            MessageFlash::ajouter("info", "Invitation refusée.");
        }

        self::rediriger('groupe', 'afficherMesInvitations');
    }
}
