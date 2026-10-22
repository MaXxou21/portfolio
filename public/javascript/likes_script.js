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





// modal principal
function openModal() {
  document.getElementById('modal').style.display = 'block';
  // Récupérer l'id de l'image cliquée
  var imgId = event.target.id;
  // Créer l'id de l'image dans le modal
  var modalImg = "modal-img-" + imgId;
  // Récupérer l'élément image dans le modal
  var modalImgElement = document.getElementById(modalImg);
  // définir block l'image dans le modal
  modalImgElement.style.display = 'block';
  // remettre le scroll en haut du modal
  document.getElementById('modal').scrollTop = 0;
  // cacher la barre de scroll de la page
  document.body.style.overflow = 'hidden';
}


// Changer de modal avec les flèches gauche et droite du clavier en utilisant plusSlides
document.addEventListener('keydown', function(event) {
  // Vérifier si le modal est ouvert
  if (document.getElementById('modal').style.display === 'block') {
    // Si la touche pressée est la flèche gauche, appeler plusSlides(-1)
    if (event.key === 'ArrowLeft') {
      plusSlides(-1);
    }
    // Si la touche pressée est la flèche droite, appeler plusSlides(1)
    else if (event.key === 'ArrowRight') {
      plusSlides(1);
    }
    // Si la touche pressée est la touche "Escape", fermer le modal
    else if (event.key === 'Escape') {
      closeModal();
    }
  }
});


// Fonction pour changer d'image dans le modal
function plusSlides(n) {
  // Récupérer tous les éléments image dans le modal
  var modalImgs = document.querySelectorAll('.modal-img');
  // Trouver l'index de l'image actuellement affichée
  var currentIndex = Array.from(modalImgs).findIndex(img => img.style.display === 'block');
  // Cacher l'image actuellement affichée
  if (currentIndex !== -1) {
    modalImgs[currentIndex].style.display = 'none';
  }
  // Calculer le nouvel index
  var newIndex = (currentIndex + n + modalImgs.length) % modalImgs.length;
  // Afficher la nouvelle image
  modalImgs[newIndex].style.display = 'block';
  // remettre le scroll en haut du modal
  document.getElementById('modal').scrollTop = 0;
}


function closeModal() {
  document.getElementById('modal').style.display = 'none';
  // Récupérer tous les éléments image dans le modal
  var modalImgs = document.querySelectorAll('.modal-img');
  // Boucle pour cacher toutes les images dans le modal
  modalImgs.forEach(function(img) {
    img.style.display = 'none';
  });
  // remettre le scroll de la page
  document.body.style.overflow = 'auto';
  
}

var window = document.getElementById('modal');
window.addEventListener('click', outsideClick);

function outsideClick(e) {
  if (e.target == modal) {
    closeModal();
  }
}