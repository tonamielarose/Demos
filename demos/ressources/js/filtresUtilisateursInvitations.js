/*
 * Configuration des filtres pour les invitations de groupe
 */
document.addEventListener('DOMContentLoaded', () => {
    // Initialisation du filtre
    // On vérifie que les éléments essentiels sont présents pour éviter des erreurs
    if (document.getElementById('typeFiltreInvitation') && document.getElementById('listeUtilisateursInvitation')) {
        setupFiltreAge('typeFiltreInvitation', 'ageMinInvitation', 'ageMaxInvitation', 'labelAgeMinInvitation', 'labelAgeMaxInvitation', 'etSpanInvitation', 'contBoutonsFiltreInvitation', 'listeUtilisateursInvitation', 'champRechercheInvitation', 'boutonAppliquerInvitation', 'boutonToutCocherInvitation', 'messageIncoherenceInvitation', null, // Car on ne met pas de filtres de groupes dans un groupe lui-même.
            'msgAucunResultatInvitation');
    }
});
