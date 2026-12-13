const carte = document.querySelector('.carte');
let depart = null;
let ecart = 0;

carte.addEventListener('pointerdown', (e) => {
	depart = e.clientX;
	carte.style.transition = 'none';
});

carte.addEventListener('pointermove', (e) => {
	ecart = e.clientX - depart;
	if (ecart > 150) ecart = 150;
	if (ecart < -150) ecart = -150;

	carte.style.transform = `translateX(${ecart}px) rotate(${ecart / 10}deg)`;
});

document.addEventListener('pointerup', () => {
	if (depart === null) return;
	depart = null;
	carte.style.transition = 'transform 0.3s';

	if (ecart > 100) {
		// La carte part à droite, puis on garde le profil
		carte.style.transform = 'translateX(500px) rotate(30deg)';
		setTimeout(() => document.querySelector('.oui').click(), 300);
	} else if (ecart < -100) {
		// La carte part à gauche, puis on passe le profil
		carte.style.transform = 'translateX(-500px) rotate(-30deg)';
		setTimeout(() => document.querySelector('.non').click(), 300);
	} else {
		// Pas assez loin : la carte revient au centre
		carte.style.transform = '';
	}
	ecart = 0;
});
