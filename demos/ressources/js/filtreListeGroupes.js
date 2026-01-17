/**
 * Gestionnaire des filtres pour la liste des groupes.
 */

const setupFiltreGroupes = (inputId, btnResetId, containerClass, msgId) => {
    const elements = {
        inputRecherche: document.getElementById(inputId),
        btnReinitialiser: document.getElementById(btnResetId),
        messageAucunResultat: document.getElementById(msgId),
        radiosStatut: document.querySelectorAll('input[name="filtreStatut"]')
    };

    const filtrerGroupes = () => {
        const texteRecherche = elements.inputRecherche ? elements.inputRecherche.value.toLowerCase().trim() : "";

        let statutSelectionne = 'tous';
        elements.radiosStatut.forEach(radio => {
            if (radio.checked) statutSelectionne = radio.value;
        });

        let nbVisible = 0;
        const groupeCartes = document.querySelectorAll(containerClass);

        groupeCartes.forEach(carte => {
            const nomGroupe = carte.getAttribute("data-nom-groupe").toLowerCase();
            const chef = carte.getAttribute("data-chef").toLowerCase();
            const estOuvert = carte.getAttribute("data-est-ouvert") === 'true';
            const correspondRecherche = !texteRecherche || nomGroupe.includes(texteRecherche) || chef.includes(texteRecherche);

            let correspondStatut = true;
            if (statutSelectionne === 'ouvert') {
                correspondStatut = estOuvert;
            } else if (statutSelectionne === 'ferme') {
                correspondStatut = !estOuvert;
            }

            if (correspondRecherche && correspondStatut) {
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

    if (elements.inputRecherche) {
        elements.inputRecherche.addEventListener("input", filtrerGroupes);
    }

    elements.radiosStatut.forEach(radio => {
        radio.addEventListener("change", filtrerGroupes);
    });

    if (elements.btnReinitialiser) {
        elements.btnReinitialiser.addEventListener("click", () => {
            if (elements.inputRecherche) elements.inputRecherche.value = "";
            elements.radiosStatut.forEach(radio => {
                if (radio.value === 'tous') radio.checked = true;
            });
            filtrerGroupes();
        });
    }
};

// Initialisation
document.addEventListener("DOMContentLoaded", () => {
    setupFiltreGroupes("rechercheGroupe", "reinitialiserFiltresGroupes", ".groupe-card", "aucunResultatGroupe");
});
