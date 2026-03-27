
// Sélection pour le curseur
const customCursor = document.querySelector('.custom-cursor');
const buttonsAndLinks = document.querySelectorAll('button, a, .logo-website, .logo, .project-illustration, input');
// Sélection des éléments HTML nécessaires
const hero = document.querySelector('.background-hero-wrapper');
const layer1_cloud1 = document.querySelector('.layer1-cloud1-wrapper');
const layer1_cloud2 = document.querySelector('.layer1-cloud2-wrapper');

const layer2_cloud1 = document.querySelector('.layer2-cloud1-wrapper');
const layer2_cloud2 = document.querySelector('.layer2-cloud2-wrapper');
const layer2_cloud3 = document.querySelector('.layer2-cloud3-wrapper');

const layer3_cloud1 = document.querySelector('.layer3-cloud1-wrapper');

const hero_container = document.querySelector('.hero-container');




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
      layer1_cloud1.style.transform = `translate3d(${deltaX * 150}px, ${deltaY * 150}px, 0)`;
      layer1_cloud2.style.transform = `translate3d(${deltaX * 200}px, ${deltaY * 200}px, 0)`;

      layer2_cloud1.style.transform = `translate3d(${deltaX * 40}px, ${deltaY * 40}px, 0)`;
      layer2_cloud2.style.transform = `translate3d(${deltaX * 60}px, ${deltaY * 60}px, 0)`;
      layer2_cloud3.style.transform = `translate3d(${deltaX * 30}px, ${deltaY * 30}px, 0)`;

      layer3_cloud1.style.transform = `translate3d(${deltaX * 10}px, ${deltaY * 10}px, 0)`;
      
    // Déplacement de l'élément hero_container en fonction des déplacements de la souris
    hero_container.style.transform = `translate3d(${deltaX * 25}px, ${deltaY * 25}px, 0)`;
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



// une fois que la page est chargée
document.addEventListener("DOMContentLoaded", function () {
    // Sélection du bouton Portfolio Créa Num
    const btnCreaNum = document.getElementById("btn-crea-num");
    // Toute les 5 secondes, activer le hover du bouton Portfolio Créa Num pendant 1 seconde
    setInterval(() => {
        btnCreaNum.classList.add("auto-btn-animation");
        setTimeout(() => {
            btnCreaNum.classList.remove("auto-btn-animation");
        }, 2000);
    }, 5000);
});

