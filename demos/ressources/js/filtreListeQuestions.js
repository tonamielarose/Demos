/**
 * Gestionnaire des filtres pour la liste des questions.
 */

const setupFiltreQuestions = (inputId, themeClass, phaseClass, btnResetId, containerClass, msgId, dropMenuClass) => {
    const elements = {
        inputRecherche: document.getElementById(inputId),
        checkboxesThemes: document.querySelectorAll(themeClass),
        checkboxesPhases: document.querySelectorAll(phaseClass),
        btnReinitialiser: document.getElementById(btnResetId),
        dropdownMenu: document.querySelector(dropMenuClass),
        messageAucunResultat: document.getElementById(msgId),
        conteneurQuestions: document.getElementById("listeQuestions") // Assuming ID from liste.php
    };

    const filtrerQuestions = () => {
        const texteRecherche = elements.inputRecherche ? elements.inputRecherche.value.toLowerCase().trim() : "";

        // On récupère les thèmes cochés
        const themesSelectionnes = Array.from(elements.checkboxesThemes)
            .filter(cb => cb.checked)
            .map(cb => cb.value);

        // On récupère les phases cochées
        const phasesSelectionnees = Array.from(elements.checkboxesPhases)
            .filter(cb => cb.checked)
            .map(cb => cb.value);

        let nbVisible = 0;
        const questionsCartes = document.querySelectorAll(containerClass);

        questionsCartes.forEach(carte => {
            const titre = carte.getAttribute("data-titre").toLowerCase();
            const organisateur = carte.getAttribute("data-organisateur").toLowerCase();
            const themes = (carte.getAttribute("data-themes") || "").split(",").filter(Boolean);
            const phase = carte.getAttribute("data-phase");

            const correspondRecherche = !texteRecherche || titre.includes(texteRecherche) || organisateur.includes(texteRecherche);

            // Si aucun thème coché, on affiche tout. Sinon, il faut un thème en commun.
            const correspondTheme = themesSelectionnes.length === 0 || themes.some(theme => themesSelectionnes.includes(theme));

            // Si aucune phase cochée, on affiche tout. Sinon, il faut que la phase corresponde.
            const correspondPhase = phasesSelectionnees.length === 0 || phasesSelectionnees.includes(phase);

            if (correspondRecherche && correspondTheme && correspondPhase) {
                carte.style.display = "";
                nbVisible++;
            } else {
                carte.style.display = "none";
            }
        });

        if (elements.messageAucunResultat) {
            elements.messageAucunResultat.style.display = nbVisible === 0 ? "" : "none";
        }
    };

    // Configuration des événements
    if (elements.inputRecherche) {
        elements.inputRecherche.addEventListener("input", filtrerQuestions);
    }

    elements.checkboxesThemes.forEach(cb => {
        cb.addEventListener("change", filtrerQuestions);
    });

    elements.checkboxesPhases.forEach(cb => {
        cb.addEventListener("change", filtrerQuestions);
    });

    if (elements.btnReinitialiser) {
        elements.btnReinitialiser.addEventListener("click", () => {
            if (elements.inputRecherche) elements.inputRecherche.value = "";

            elements.checkboxesThemes.forEach(cb => cb.checked = false);
            elements.checkboxesPhases.forEach(cb => cb.checked = false);

            filtrerQuestions();
        });
    }

    if (elements.dropdownMenu) {
        elements.dropdownMenu.addEventListener("click", (e) => e.stopPropagation());
    }
};

// Initialisation
document.addEventListener("DOMContentLoaded", () => {
    setupFiltreQuestions("rechercheQuestion", ".theme-filter", ".phase-filter", "reinitialiserFiltres", ".question-card", "aucunResultat", ".dropdown-menu");
});
