document.addEventListener('DOMContentLoaded', function () {

    // =========================================================
    // APPARITION DES TITRES AU SCROLL (IntersectionObserver)
    // ---------------------------------------------------------
    // IntersectionObserver surveille quand un élément entre dans
    // la fenêtre visible. Dès que 20 % d'un h2/h3 est visible
    // (threshold: 0.2), la classe "visible" est ajoutée et le
    // CSS déclenche la transition opacity 0 → 1.
    // Avantage sur un listener "scroll" classique : le navigateur
    // gère l'observation nativement, sans calcul à chaque pixel.
    // =========================================================
    const titres = document.querySelectorAll('h2, h3');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, { threshold: 0.2 });
    titres.forEach(titre => observer.observe(titre));

    // =========================================================
    // PARALLAXE HERO (vidéo de fond)
    // ---------------------------------------------------------
    // À chaque pixel scrollé, la vidéo est déplacée vers le bas
    // à la moitié de la vitesse (×0.5). Le décalage de vitesse
    // entre l'arrière-plan et le contenu crée l'illusion de
    // profondeur caractéristique de l'effet parallaxe.
    // =========================================================
    const video = document.querySelector('.banner video');
    window.addEventListener('scroll', () => {
        if (video) {
            video.style.transform = `translateY(${window.scrollY * 0.5}px)`;
        }
    });

    // =========================================================
    // CARROUSEL PERSONNAGES (Swiper.js)
    // ---------------------------------------------------------
    // effect:'coverflow' → effet de couverture 3D (rotation + profondeur)
    // centeredSlides:true → la slide active est toujours centrée
    // slidesPerView:'auto' → respecte la largeur CSS des slides (420 px)
    // loop:true → Swiper duplique les slides en coulisses pour
    //             permettre un défilement infini sans rupture
    // =========================================================
    new Swiper('.mySwiper', {
        effect: 'coverflow',
        grabCursor: true,
        centeredSlides: true,
        slidesPerView: 'auto',
        loop: true,
        coverflowEffect: {
            rotate: 40,
            stretch: 0,
            depth: 20,
            modifier: 1,
            slideShadows: false,
        },
    });

    // =========================================================
    // PARALLAXE NUAGES (requestAnimationFrame)
    // ---------------------------------------------------------
    // getBoundingClientRect() retourne la position de #place
    // par rapport à la fenêtre en temps réel. On calcule la
    // progression de la section dans le viewport (progress) puis
    // on déplace les nuages vers la gauche proportionnellement
    // (capped à 300 px pour ne pas sortir de l'écran).
    // requestAnimationFrame synchronise la mise à jour avec le
    // rafraîchissement écran (60 fps) pour une animation fluide.
    // =========================================================
    const clouds = document.querySelectorAll('.place__cloud');
    const placeSection = document.querySelector('#place');

    function updateClouds() {
        if (placeSection) {
            const rect = placeSection.getBoundingClientRect();
            const progress = Math.max(0, window.innerHeight - rect.top);
            const offset = Math.min(progress * 0.3, 300);
            clouds.forEach(cloud => {
                cloud.style.transform = `translateX(-${offset}px)`;
            });
        }
        requestAnimationFrame(updateClouds);
    }
    requestAnimationFrame(updateClouds);

    // =========================================================
    // MENU BURGER
    // ---------------------------------------------------------
    // Un clic sur le bouton bascule la classe "is-open" sur le
    // menu et le bouton (le CSS gère la transformation ☰ → ✕).
    // À l'ouverture, chaque lien apparaît avec un décalage
    // progressif (stagger) : 150 ms de base + 150 ms par lien.
    // L'effet de cascade est produit par setTimeout, sans librairie.
    // =========================================================
    const burgerBtn = document.querySelector('.menu-toggle');
    const navMenu = document.querySelector('.nav-menu');
    const navLinks = document.querySelectorAll('.nav-menu > li a');

    burgerBtn.addEventListener('click', () => {
        navMenu.classList.toggle('is-open');
        burgerBtn.classList.toggle('is-open');
        if (navMenu.classList.contains('is-open')) {
            navLinks.forEach((link, index) => {
                link.style.opacity = '0';
                link.style.transform = 'translateY(20px)';
                setTimeout(() => {
                    link.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                    link.style.opacity = '1';
                    link.style.transform = 'translateY(0)';
                }, 150 + index * 150);
            });
        }
    });

});
