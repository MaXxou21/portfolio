// Sélection pour le curseur
const customCursor = document.querySelector('.custom-cursor');
const buttonsAndLinks = document.querySelectorAll('button, a, .logo-website, .logo, .project-illustration, input, .close, #scroll-to-content, .title-nav-item');

// Fonction pour déplacer le curseur personnalisé
function moveCursor(e) {
  window.requestAnimationFrame(() => {
    customCursor.style.top = e.clientY + 'px';
    customCursor.style.left = e.clientX + 'px';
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