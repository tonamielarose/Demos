<?php /** @var string $titre */

use App\Demos\Lib\ConnexionUtilisateur;
use App\Demos\Lib\MessageFlash;

?>

<!DOCTYPE html>

<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo $titre; ?></title>


    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="../ressources/css/bootstrap.css">
    <link rel="stylesheet" href="../ressources/css/custom.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>

<body class="d-flex flex-column min-vh-100">

    <header>

        <nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm px-3 mb-4">
            <div class="container-fluid">
                <a href="?controleur=accueil&action=afficherAccueil" class="d-lg-none text-decoration-none">
                    <img src="../ressources/img/maison.png" alt="home" width="30" height="30">
                </a>
                <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarContent" aria-controls="navbarContent" aria-expanded="false"
                    aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse w-100 mt-3 mt-lg-0" id="navbarContent">
                    <div class="row w-100 align-items-center g-2 m-0">
                        <div
                            class="col-lg-4 d-flex justify-content-start flex-column flex-lg-row gap-2 order-2 order-lg-1 mt-0">
                            <?php if (ConnexionUtilisateur::estConnecte()): ?>
                                <a class="btn btn-primary"
                                    href="?controleur=utilisateur&action=afficherDetail&login=<?= rawurlencode(ConnexionUtilisateur::getLoginUtilisateurConnecte()) ?>">
                                    <?= htmlspecialchars(ConnexionUtilisateur::getLoginUtilisateurConnecte()) ?>
                                </a>
                                <a class="btn btn-primary"
                                    href="?controleur=utilisateur&action=deconnexion">
                                    Se déconnecter
                                </a>
                            <?php else: ?>
                                <a class="btn btn-primary"
                                    href="?controleur=utilisateur&action=afficherFormulaireConnexion">
                                    Connexion/Inscription
                                </a>
                            <?php endif; ?>
                        </div>

                        <div
                            class="col-lg-4 d-flex justify-content-center flex-column flex-lg-row gap-2 order-1 order-lg-2 mt-0">
                            <a class="btn btn-outline-primary"
                                href="?controleur=question&action=afficherListe">
                                Questions
                            </a>

                            <?php if (ConnexionUtilisateur::estConnecte()): ?>
                                <a class="btn btn-outline-primary position-relative"
                                    href="?controleur=groupe&action=afficherListe">
                                    Groupes
                                    <?php if (isset($nbInvitationsGlobale) && $nbInvitationsGlobale > 0): ?>
                                        <span
                                            class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                            <?= $nbInvitationsGlobale ?>
                                            <span class="visually-hidden">invitations</span>
                                        </span>
                                    <?php endif; ?>
                                </a>
                            <?php endif; ?>

                            <?php if (ConnexionUtilisateur::estAdministrateur()): ?>
                                <a class="btn btn-outline-primary"
                                    href="?controleur=utilisateur&action=afficherListe">
                                    Utilisateurs
                                </a>
                                <a class="btn btn-outline-primary"
                                    href="?controleur=theme&action=afficherListe">
                                    Thèmes
                                </a>
                            <?php endif; ?>
                        </div>

                        <div class="col-lg-4 d-none d-lg-flex justify-content-end order-3 mt-0">
                            <a href="?controleur=accueil&action=afficherAccueil"
                                class="d-flex align-items-center justify-content-center p-1 text-decoration-none me-3">
                                <img src="../ressources/img/maison.png" alt="home" width="30" height="30">
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </nav>


    </header>

    <main class="container d-flex flex-column align-items-center justify-content-center my-4">

        <?php
        $messages = MessageFlash::lireTousMessages();
        foreach ($messages as $type => $messagesType) {
            foreach ($messagesType as $message) {
                echo '<div class="alert alert-' . $type . ' alert-dismissible fade show w-100" role="alert">';
                echo htmlspecialchars($message);
                echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
                echo '</div>';
            }
        }
        ?>

        <?php
        /** @var string $cheminCorpsVue */
        require __DIR__ . "/{$cheminCorpsVue}";
        ?>

    </main>

    <footer class="bg-light text-center py-3 mt-auto">
        <p class="mb-0">
            Site de vote.
        </p>
    </footer>

    <!-- Bootstrap JS (bundle) -->
    <script src="../ressources/js/bootstrap.bundle.js"></script>

</body>

</html>