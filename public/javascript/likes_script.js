var likeCount = document.getElementById('like-count');
var likeBtn = document.getElementById('like-btn');
// On récupère l'id de la page actuelle contenue dans un div avec l'id "id_project"
var id_project = document.getElementById('id-project').innerHTML;
var cookie_name_id_project = 'id_project_' + id_project;

// Fonction pour inverser l'état de "j'aime"
function toggleLike() {
    // Si l'utilisateur a déjà aimé, retirer le "j'aime"
    if (likeBtn.classList.contains('liked')) {
      likeBtn.classList.remove('liked');
      deleteLikes();
    } else { // Sinon, ajouter un "j'aime"
      likeBtn.classList.add('liked');
      updateLikes();
    }
    // délai de 1 seconde pour mettre à jour la récupération du nombre de "j'aime"
    setTimeout(function() {
        getLikes();
    }, 200);
}

// Fonction pour récupérer le nombre de "j'aime" depuis la base de données
function getLikes() {
    var xhr = new XMLHttpRequest();
    xhr.open("GET", "/api/likes/get-likes/" + id_project, true);
    xhr.onreadystatechange = function() {
      if (xhr.readyState === 4 && xhr.status === 200) {
        likeCount.innerHTML = xhr.responseText;
        if (xhr.responseText == "") {
          likeCount.innerHTML = 0;
        }
      }
    };
    xhr.send();
    // On vérifie si le cookie "liked" existe et si un cookie avec la valeur de l'id existe et est égal à celui de id_project, on ajoute la classe liked à "likeBtn"
    if (sessionStorage.getItem(cookie_name_id_project) === id_project) { 
      likeBtn.classList.add('liked');
    }
}

function updateLikes() {
  // On vérifie si un cookie avec la valeur de l'id existe et est égal à celui de id_project
  if (sessionStorage.getItem(cookie_name_id_project) === id_project) {  
    console.log('already liked')
    return;
  } else {
    // Enregistrer le nombre de "j'aime" dans la base de données
    var xhr = new XMLHttpRequest();
    var url = '/api/likes/update-likes';
    xhr.open("POST", url, true);
    xhr.setRequestHeader("Content-Type", "application/json");
    // xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    
    // On envoie un json avec l'id du projet et le nombre de likes
    var data = JSON.stringify({"id_project": id_project, "count": 1});
    xhr.send(data);
    // On définit le cookie de session "liked" à true
    sessionStorage.setItem('liked', 'true');
    // On définit le cookie de session "id" à l'id du projet
    sessionStorage.setItem(cookie_name_id_project, id_project);
  }
}

function deleteLikes() {
  // On récupère l'id de la page actuelle contenue dans un div avec l'id "id_project"
  var id_project = document.getElementById('id-project').innerHTML;
  // Enregistrer le nombre de "j'aime" dans la base de données
  var xhr = new XMLHttpRequest();
  var url = '/api/likes/delete-likes';
  xhr.open("POST", url, true);
  xhr.setRequestHeader("Content-Type", "application/json");
  // On envoie un json avec l'id du projet et le nombre de likes
  var data = JSON.stringify({"id_project": id_project, "count": -1});
  xhr.send(data);
  // On détruit le cookie de session "liked"
  sessionStorage.setItem('liked', 'false');
  // On détruit le cookie de session "id"
  sessionStorage.removeItem(cookie_name_id_project);
}


// Récupérer le nombre de "j'aime" initial
getLikes();



// Script du hero
/*
const hero = document.querySelector('.hero');
const background = document.querySelector('.background-hero');

// Fonction pour déplacer le background avec un effet de parallaxe
function moveBackground(e) {
  window.requestAnimationFrame(() => {
    // Récupération des dimensions et position de l'élément hero
    const heroRect = hero.getBoundingClientRect();
    const centerX = heroRect.left + heroRect.width / 2;
    const centerY = heroRect.top + heroRect.height / 2;
    // Calcul des déplacements en fonction de la position de la souris par rapport à l'élément hero
    const deltaX = (e.clientX - centerX) / heroRect.width;
    const deltaY = (e.clientY - centerY) / heroRect.height;
    // Déplacement de l'élément background en fonction des déplacements de la souris
    background.style.transform = `translate3d(${deltaX * 24}px, ${deltaY * 24}px, 0)`;
  });
}

// Ajout de l'événement de déplacement de la souris
document.addEventListener('mousemove', moveBackground);
*/




function openModal() {
  document.getElementById('modal').style.display = 'block';
}

function closeModal() {
  document.getElementById('modal').style.display = 'none';
}

var window = document.getElementById('modal');
window.addEventListener('click', outsideClick);

function outsideClick(e) {
  if (e.target == modal) {
    closeModal();
  }
}