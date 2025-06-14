// Sélection pour le curseur
const customCursor = document.querySelector('.custom-cursor');
const buttonsAndLinks = document.querySelectorAll('button, a, .logo-website, .logo, .project-illustration, input');
// Sélection des éléments HTML nécessaires
const hero = document.querySelector('.hero');
const background = document.querySelector('.background-hero');
const background_2 = document.querySelector('.background-hero-2');
const background_3 = document.querySelector('.background-hero-3');

// Effet parallax pour les éléments de fond

// Fonction pour déplacer le curseur personnalisé
function moveCursor(e) {
  window.requestAnimationFrame(() => {
    customCursor.style.top = e.clientY + 'px';
    customCursor.style.left = e.clientX + 'px';
    // Récupération des dimensions et position de l'élément hero
    const heroRect = hero.getBoundingClientRect();
    const centerX = heroRect.left + heroRect.width / 2;
    const centerY = heroRect.top + heroRect.height / 2;
    // Calcul des déplacements en fonction de la position de la souris par rapport à l'élément hero
    const deltaX = (e.clientX - centerX) / heroRect.width;
    const deltaY = (e.clientY - centerY) / heroRect.height;
    // Si la largeur de la fenêtre est supérieure à 1200px
    if(window.innerWidth > 1200){
    // Si l'élément background_3 existe.
    if(background_3 != null){
        // Déplacement de l'élément background_3 en fonction des déplacements de la souris
        background_3.style.transform = `translate3d(${deltaX * 12}px, ${deltaY * 12}px, 0)`;
    }
    // Si l'élément background_2 existe
    if(background_2 != null){
        // Déplacement de l'élément background_2 en fonction des déplacements de la souris
        background_2.style.transform = `translate3d(${deltaX * 17}px, ${deltaY * 17}px, 0)`;
    }
    // Déplacement de l'élément background en fonction des déplacements de la souris
    background.style.transform = `translate3d(${deltaX * 27}px, ${deltaY * 27}px, 0)`;
    // Déplacement de l'élément hero_container en fonction des déplacements de la souris
    //hero_container.style.transform = `translate3d(${deltaX * 37}px, ${deltaY * 37}px, 0)`;
    // Si l'URL est la page d'accueil
    /*if(window.location.pathname == "/" || window.location.pathname == "/accueil"){
        // Déplacement de l'élément navbar_container en fonction des déplacements de la souris
        navbar_container.style.transform = `translate3d(${deltaX * 42}px, ${deltaY * 42}px, 0)`;
    }*/
    }
  });
}

// Ajout de l'événement de déplacement de la souris
document.addEventListener('mousemove', moveCursor);

// Fonction pour changer la classe du curseur personnalisé
function changeCursorClass(className) {
  customCursor.className = `custom-cursor ${className}`;
}

// Ajout des événements de survol pour changer la classe du curseur personnalisé
buttonsAndLinks.forEach((element) => {
  element.addEventListener('mouseover', () => {
    changeCursorClass('select-cursor');
  });
  element.addEventListener('mouseout', () => {
    changeCursorClass('');
  });
});
/*
// une fois que la page est chargée
window.addEventListener('load', () => {
  AOS.init();
  console.log("AOS initialized");
});*/