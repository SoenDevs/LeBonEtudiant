const wizardBtn = document.querySelector('.hero__wizard');
const wizardPopup = document.querySelector('#wizardPopup');
const wizardClose = document.getElementById('popup__close');
const wizardOverlay = document.querySelector('.wizard-overlay');


const wizardSteps = document.querySelectorAll('.wizard-step');
const wizardPrev = document.getElementById('wizardPrev');
const wizardNext = document.getElementById('wizardNext');
const wizardProgress = document.querySelector('.popup__progress');
const wizardVague = document.querySelector('.popup__vague');
const cases = wizardPopup.querySelectorAll('input[type="checkbox"]');

let currentStep = 0;

// Affiche l'étape en cours, la barre et les bons boutons
function afficherEtape() {
    wizardSteps.forEach((step, i) => step.classList.toggle('active', i === currentStep));
    wizardProgress.style.width = (currentStep * 33.33) + '%';

    // Vague turquoise à l'étape 2, rose aux autres (sur tel)
    wizardVague.classList.toggle('popup__vague--turquoise', currentStep === 1);

    // Pas de "Précédent" sur la première question
    wizardPrev.style.display = currentStep === 0 ? 'none' : '';

    if (currentStep === wizardSteps.length - 1) {
        wizardNext.textContent = 'Rechercher';
    } else {
        wizardNext.textContent = 'Suivant';
    }
}

function resetWizard() {
    currentStep = 0;
    cases.forEach(checkbox => checkbox.checked = false);
    wizardNext.disabled = false;
    afficherEtape();
}

// Valeur cochée pour une question ('' si rien n'est coché)
function valeur(nom) {
    const coche = wizardPopup.querySelector(`input[name="${nom}"]:checked`);
    return coche ? coche.value : '';
}

// Une seule réponse par question : cocher une case décoche les autres
cases.forEach(checkbox => {
    checkbox.addEventListener('change', () => {
        if (!checkbox.checked) return;
        wizardPopup.querySelectorAll(`input[name="${checkbox.name}"]`).forEach(autre => {
            if (autre !== checkbox) autre.checked = false;
        });
    });
});

wizardBtn.addEventListener('click', () => {
    wizardPopup.classList.add('active');
    wizardOverlay.classList.add('active');
    wizardPopup.classList.add('popup__wizard--open')
});

wizardClose.addEventListener('click', () => {
    wizardPopup.classList.remove('active');
    wizardOverlay.classList.remove('active');
    resetWizard();
});

document.querySelectorAll('.popup__check > div').forEach(div => {
    div.addEventListener('click', (e) => {
        const checkbox = div.querySelector('input[type="checkbox"]');
        if (e.target !== checkbox) {
            checkbox.checked = !checkbox.checked;
            checkbox.dispatchEvent(new Event('change', { bubbles: true }));
        }
    });
});

wizardPrev.addEventListener('click', () => {
    if (currentStep > 0) {
        currentStep--;
        afficherEtape();
    }
});

wizardNext.addEventListener('click', () => {
    if (currentStep < wizardSteps.length - 1) {
        currentStep++;
        afficherEtape();
    } else {
        // Dernière question : on lance la recherche sur la CVthèque
        wizardNext.disabled = true;
        wizardProgress.style.width = '100%';
        setTimeout(() => {
            window.location.href = `/cvteck?specialite=${valeur('specialite')}&niveau=${valeur('niveau')}&contrat=${valeur('contrat')}`;
        }, 600);
    }
});

afficherEtape();