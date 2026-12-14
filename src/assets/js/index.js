const wizardBtn = document.querySelector('.hero__wizard');
const wizardPopup = document.querySelector('#wizardPopup');
const wizardClose = document.getElementById('popup__close');

const wizardSteps = document.querySelectorAll('.wizard-step');
const wizardNext = document.getElementById('wizardNext');
const wizardProgress = document.querySelector('.popup__progress');

let currentStep = 0;

function resetWizard() {
    currentStep = 0;
    wizardSteps.forEach(step => step.classList.remove('active'));
    wizardSteps[0].classList.add('active');
    wizardPopup.querySelectorAll('input[type="checkbox"]').forEach(checkbox => {
        checkbox.checked = false;
    });
    wizardProgress.style.width = '0%';
    wizardNext.textContent = 'Suivant';
}

wizardBtn.addEventListener('click', () => {
    wizardPopup.classList.add('active');
});

wizardClose.addEventListener('click', () => {
    wizardPopup.classList.remove('active');
    resetWizard();
});

wizardNext.addEventListener('click', () => {
    if (currentStep < wizardSteps.length - 1) {
        wizardSteps[currentStep].classList.remove('active');
        currentStep++;
        wizardSteps[currentStep].classList.add('active');
        wizardProgress.style.width = (currentStep * 33.33) + '%';
        if (currentStep === wizardSteps.length - 1) {
            wizardNext.textContent = 'Rechercher';
        }
    } else {
        wizardNext.disabled = true;
        wizardProgress.style.width = '100%';
        setTimeout(() => {
            wizardPopup.classList.remove('active');
            resetWizard();
            wizardNext.disabled = false;
        }, 600);
    }
});