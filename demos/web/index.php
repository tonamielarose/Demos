<?php

require_once __DIR__ . '/../src/Lib/Psr4AutoloaderClass.php';

use App\Demos\Lib\MessageFlash;

// initialisation en activant l'affichage de débogage
$chargeurDeClasse = new App\Demos\Lib\Psr4AutoloaderClass(false);
$chargeurDeClasse->register();
// enregistrement d'une association "espace de nom" → "dossier"
$chargeurDeClasse->addNamespace('App\Demos', __DIR__ . '/../src');

use App\Demos\Lib\Conteneur;
use App\Demos\Configuration\Services;

//Enregistrement des services dans le conteneur de dépendances
try {
    Services::enregistrerServices();
} catch (PDOException $e) {
    echo 'Une erreur est survenue lors de la connexion avec la base de donnée...';
    exit();
}

$action = $_GET['action'] ?? "afficherAccueil";
$nomControleur = $_GET['controleur'] ?? 'accueil';
$serviceName = "controleur_" . strtolower($nomControleur);

$conteneur = Conteneur::getInstance();

// Récupération du contrôleur via le conteneur
$controleur = $conteneur->recupererService($serviceName);

if ($controleur === null) {
    MessageFlash::ajouter("danger", "Erreur : Contrôleur non valide.");
    $conteneur->recupererService('controleur_generique')->rediriger("question", "afficherListe");
} else {
    // Vérifier si la méthode existe dans l'OBJET contrôleur
    if (method_exists($controleur, $action)) {
        $controleur->$action();
    } else {
        MessageFlash::ajouter("danger", "Erreur : Action non valide.");
        $conteneur->recupererService('controleur_generique')->rediriger("question", "afficherListe");
    }
}