// Configuration pour les auteurs
if (document.getElementById('typeFiltreAge') && document.getElementById('listeAuteurs')) {
    // Initialisation du filtre utilisateurs (Age + Recherche + Groupes)
    setupFiltreUtilisateurs(// Age
        'typeFiltreAge', 'ageMinFiltre', 'ageMaxFiltre', 'labelAgeMin', 'labelAgeMax', 'etSpan', 'contBoutonsFiltreAge', // Containers
        'listeAuteurs', 'champRechercheAuteur', // Boutons
        'boutonAppliquerFiltre', 'boutonToutCocherAuteurs', 'messageIncoherenceFiltres', // Groupes (optionnel)
        'listeGroupesAuteurs', // Msg Aucun Résultat (optionnel)
        'msgAucunResultatAuteurs');

    // Initialisation de la recherche dans la liste des groupes (Auteurs)
    setupRechercheListe('rechercheGroupeAuteur', 'listeGroupesAuteurs');
}

// Configuration pour les votants
if (document.getElementById('typeFiltreAgeVotants')) {
    setupFiltreUtilisateurs('typeFiltreAgeVotants', 'ageMinFiltreVotants', 'ageMaxFiltreVotants', 'labelAgeMinVotants', 'labelAgeMaxVotants', 'etSpanVotants', 'contBoutonsFiltreAgeVotants', 'listeVotants', 'champRechercheVotants', 'boutonAppliquerFiltreVotants', 'boutonToutCocherVotants', 'messageIncoherenceFiltresVotants', 'listeGroupesVotants', 'msgAucunResultatVotants');

    setupRechercheListe('rechercheGroupeVotant', 'listeGroupesVotants');
}


// Gestion des sections dynamiques
document.getElementById('add-section-btn')?.addEventListener('click', function () {
    const container = document.getElementById('section-container');
    const sectionNumber = container.children.length + 1;
    const newSection = document.createElement('div');
    newSection.className = 'input-group mb-2';
    newSection.innerHTML = `
        <input type="text" class="form-control" name="sections[]" placeholder="Titre de la section ${sectionNumber}" required>
        <button type="button" class="btn btn-outline-danger btn-sm" onclick="this.parentElement.remove()">Supprimer</button>
    `;
    container.appendChild(newSection);
});

// Gestion des thèmes dynamiques
document.addEventListener('DOMContentLoaded', function () {
    const themesContainer = document.getElementById('themes-container');
    const addThemeBtn = document.getElementById('add-theme-btn');

    if (addThemeBtn && themesContainer) {
        addThemeBtn.addEventListener('click', function () {
            const firstSelect = themesContainer.querySelector('select[name="themes[]"]');
            if (firstSelect) {
                const newTheme = document.createElement('div');
                newTheme.className = 'input-group mb-2';
                newTheme.innerHTML = `
                    <select class="form-select" name="themes[]" required>${firstSelect.innerHTML}</select>
                    <button type="button" class="btn btn-outline-danger btn-sm btn-remove-theme">Supprimer</button>
                `;
                themesContainer.appendChild(newTheme);
            }
        });

        themesContainer.addEventListener('click', function (event) {
            if (event.target.classList.contains('btn-remove-theme')) {
                const group = event.target.closest('.input-group');
                if (themesContainer.children.length > 1) {
                    group.remove();
                } else {
                    group.querySelector('select').value = '';
                }
            }
        });
    }
});