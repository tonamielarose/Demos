/**
 * Librairie de filtres génériques
 * Contient les fonctions utilitaires pour le filtrage par âge et par groupes.
 */

// Utilitaire pour calculer l'âge
window.calculerAge = (dateString) => {
    if (!dateString) return null;
    const dateNaissance = new Date(dateString);
    const aujourdHui = new Date();
    let age = aujourdHui.getFullYear() - dateNaissance.getFullYear();
    const ecartMois = aujourdHui.getMonth() - dateNaissance.getMonth();
    if (ecartMois < 0 || (ecartMois === 0 && aujourdHui.getDate() < dateNaissance.getDate())) {
        age--;
    }
    return age;
};

// Vérifie la cohérence des bornes min/max
window.estFiltreCoherent = (type, ageMin, ageMax) => {
    if (type !== 'intervalle') return true;
    if (!ageMin || !ageMax) return false;
    return parseInt(ageMin, 10) <= parseInt(ageMax, 10);
};

// Utilitaire pour rechercher dans une liste simple (ex: liste des groupes)
window.setupRechercheListe = (idInputRecherche, idConteneurItems, classItem = '.form-check') => {
    const input = document.getElementById(idInputRecherche);
    const conteneur = document.getElementById(idConteneurItems);

    if (!input || !conteneur) return;

    input.addEventListener('input', () => {
        const recherche = input.value.toLowerCase().trim();
        const items = conteneur.querySelectorAll(classItem);

        items.forEach(item => {
            const label = item.querySelector('label')?.textContent.toLowerCase() || '';
            if (!recherche || label.includes(recherche)) {
                item.style.display = '';
            } else {
                item.style.display = 'none';
            }
        });
    });
};

/**
 * Configuration principale du filtre utilisateurs
 * Combine text search, age filtering, and group filtering.
 */
window.setupFiltreUtilisateurs = (// Args Age
    typeSelectId, ageMinId, ageMaxId, labelMinId, labelMaxId, etSpanId, contBoutonsId, // Args Containers & Search
    conteneurItemsId, champRechercheId, // Args Buttons
    btnAppliquerId, btnToutCocherId, idMsgIncoherence, // Args Groupes (Optional)
    idConteneurGroupes = null, // Args Message Aucun Résultat (Optional)
    idMsgAucunResultat = null) => {

    // Références DOM
    const elements = {
        typeSelect: document.getElementById(typeSelectId),
        ageMin: document.getElementById(ageMinId),
        ageMax: document.getElementById(ageMaxId),
        labelMin: document.getElementById(labelMinId),
        labelMax: document.getElementById(labelMaxId),
        etSpan: document.getElementById(etSpanId),
        contBoutons: document.getElementById(contBoutonsId),
        boutonAppliquer: document.getElementById(btnAppliquerId),
        boutonToutCocher: document.getElementById(btnToutCocherId),
        messageIncoherence: document.getElementById(idMsgIncoherence),
        champRecherche: document.getElementById(champRechercheId),
        conteneurItems: document.getElementById(conteneurItemsId),
        conteneurGroupes: idConteneurGroupes ? document.getElementById(idConteneurGroupes) : null,
        messageAucunResultat: idMsgAucunResultat ? document.getElementById(idMsgAucunResultat) : null
    };

    // Vérifier que les éléments essentiels existent
    if (!elements.typeSelect || !elements.conteneurItems || !elements.champRecherche) {
        console.warn("setupFiltreUtilisateurs: Eléments manquants.");
        return;
    }

    // Etat interne du filtre
    const etat = {
        actif: false, // Pour l'âge
        type: 'aucun', min: null, max: null, groupesSelectionnes: [] // Liste des IDs de groupes cochés (si activé)
    };

    // Mise en cache des items utilisateurs
    const itemsCache = Array.from(elements.conteneurItems.querySelectorAll('.form-check')).map(item => ({
        element: item,
        input: item.querySelector('.form-check-input'),
        label: item.querySelector('.form-check-label')?.textContent.toLowerCase() || '',
        age: window.calculerAge(item.getAttribute('data-date-naissance')),
        groupes: (item.getAttribute('data-groupes') || '').split(',').map(s => s.trim()).filter(s => s !== '').map(Number)
    }));

    // Cache des checkboxes de groupes si elles existent
    const groupesCache = elements.conteneurGroupes ? Array.from(elements.conteneurGroupes.querySelectorAll('input[type="checkbox"]')) : [];


    // Fonction pour mettre à jour l'état du bouton "Tout cocher"
    const mettreAJourBoutonToutCocher = () => {
        const itemsVisibles = itemsCache.filter(item => item.element.style.display !== 'none');

        if (itemsVisibles.length === 0) {
            elements.boutonToutCocher.disabled = true;
            elements.boutonToutCocher.textContent = 'Tout cocher';
            elements.boutonToutCocher.classList.add('disabled');
            return;
        }

        elements.boutonToutCocher.disabled = false;
        elements.boutonToutCocher.classList.remove('disabled');

        const tousCoches = itemsVisibles.every(item => item.input.checked);
        elements.boutonToutCocher.textContent = tousCoches ? 'Tout décocher' : 'Tout cocher';
    };

    // Fonction de filtrage principale
    const appliquerFiltres = () => {
        const recherche = elements.champRecherche.value.toLowerCase().trim();
        let nbVisibles = 0;

        itemsCache.forEach(item => {
            // 1. Filtre par recherche texte
            const matchRecherche = !recherche || item.label.includes(recherche);

            // 2. Filtre par âge (si actif)
            let matchAge = true;
            if (etat.actif && item.age !== null) {
                switch (etat.type) {
                    case 'sup':
                        matchAge = !etat.min || item.age > etat.min;
                        break;
                    case 'inf':
                        matchAge = !etat.min || item.age < etat.min;
                        break;
                    case 'egal':
                        matchAge = !etat.min || item.age === etat.min;
                        break;
                    case 'intervalle':
                        matchAge = etat.min !== null && etat.max !== null && item.age >= etat.min && item.age <= etat.max;
                        break;
                }
            }

            // 3. Filtre par Groupe (si actif)
            let matchGroupe = true;
            if (etat.groupesSelectionnes.length > 0) {
                // L'utilisateur doit avoir AU MOINS UN des groupes sélectionnés (Intersection non vide)
                const aUnGroupeCommun = item.groupes.some(gId => etat.groupesSelectionnes.includes(gId));
                if (!aUnGroupeCommun) {
                    matchGroupe = false;
                }
            }

            // Combinaison
            if (matchRecherche && matchAge && matchGroupe) {
                item.element.style.removeProperty('display');
                nbVisibles++;
            } else {
                item.element.style.setProperty('display', 'none', 'important');
            }
        });

        // Gestion du message "Aucun résultat"
        if (elements.messageAucunResultat) {
            if (nbVisibles === 0) {
                elements.messageAucunResultat.style.display = '';
            } else {
                elements.messageAucunResultat.style.display = 'none';
            }
        }

        mettreAJourBoutonToutCocher();
    };

    // Mise à jour de l'UI Age
    const mettreAJourUIAge = () => {
        const type = elements.typeSelect.value;
        const isIntervalle = type === 'intervalle';
        const isAucun = type === 'aucun';

        if (isAucun) {
            elements.ageMin.hidden = true;
            elements.ageMax.hidden = true;
            elements.labelMin.style.display = 'none';
            elements.labelMax.style.display = 'none';
            elements.etSpan.style.display = 'none';
            elements.contBoutons.style.display = 'none';
        } else {
            elements.contBoutons.style.display = '';
            elements.ageMin.hidden = false;
            elements.labelMin.style.display = '';

            if (isIntervalle) {
                elements.labelMin.textContent = 'Âge min';
                elements.labelMax.style.display = '';
                elements.etSpan.style.display = '';
                elements.ageMax.hidden = false;
            } else {
                elements.labelMin.textContent = 'Âge';
                elements.labelMax.style.display = 'none';
                elements.etSpan.style.display = 'none';
                elements.ageMax.hidden = true;
                elements.ageMax.value = '';
            }
        }
    };

    const reinitialiserAge = () => {
        elements.typeSelect.value = 'aucun';
        elements.ageMin.value = '';
        elements.ageMax.value = '';
        elements.messageIncoherence.style.display = 'none';
        etat.actif = false;
        etat.type = 'aucun';
        etat.min = null;
        etat.max = null;
        mettreAJourUIAge();
        appliquerFiltres();
    };

    // Listeners Age
    elements.typeSelect.addEventListener('change', () => {
        if (elements.typeSelect.value === 'aucun') reinitialiserAge(); else mettreAJourUIAge();
    });

    [elements.ageMin, elements.ageMax].forEach(el => {
        el.addEventListener('input', function () {
            this.value = Math.max(0, Math.min(150, parseInt(this.value) || 0));
        });
    });

    elements.boutonAppliquer.addEventListener('click', () => {
        const type = elements.typeSelect.value;
        const valMin = parseInt(elements.ageMin.value, 10);
        const valMax = parseInt(elements.ageMax.value, 10);

        if (!window.estFiltreCoherent(type, elements.ageMin.value, elements.ageMax.value)) {
            elements.messageIncoherence.style.display = '';
            return;
        }

        elements.messageIncoherence.style.display = 'none';
        etat.actif = true;
        etat.type = type;
        etat.min = isNaN(valMin) ? null : valMin;
        etat.max = isNaN(valMax) ? null : valMax;
        appliquerFiltres();
    });

    // Listener Recherche Texte
    elements.champRecherche.addEventListener('input', appliquerFiltres);

    // Listeners Item Checkboxes (pour le btn tout cocher)
    itemsCache.forEach(item => {
        item.input.addEventListener('change', mettreAJourBoutonToutCocher);
    });

    // Listener Bouton Tout Cocher
    elements.boutonToutCocher.addEventListener('click', function () {
        const itemsVisibles = itemsCache.filter(item => item.element.style.display !== 'none');
        if (itemsVisibles.length === 0) return;
        const tousCoches = itemsVisibles.every(item => item.input.checked);
        const nouvelEtat = !tousCoches;
        itemsVisibles.forEach(item => item.input.checked = nouvelEtat);
        mettreAJourBoutonToutCocher();
    });

    // Listeners Groupes (si activé)
    if (groupesCache.length > 0) {
        groupesCache.forEach(chk => {
            chk.addEventListener('change', () => {
                // Recalculer les groupes sélectionnés
                etat.groupesSelectionnes = groupesCache
                    .filter(c => c.checked)
                    .map(c => parseInt(c.value, 10));

                appliquerFiltres();
            });
        });
    }

    // Init
    mettreAJourUIAge();
    appliquerFiltres();
};

// Alias pour compatibilité descendante
window.setupFiltreAge = window.setupFiltreUtilisateurs;
