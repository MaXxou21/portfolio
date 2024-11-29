// Vérifier si l'utilisateur a déjà aimé la publication
if (sessionStorage.getItem('liked') === 'true') {
    document.getElementById('like-btn').classList.add('liked');
  }
  
  // Fonction pour inverser l'état de "j'aime"
  function toggleLike() {
    var likeCount = document.getElementById('like-count');
    var likeBtn = document.getElementById('like-btn');
  
    // Si l'utilisateur a déjà aimé, retirer le "j'aime"
    if (likeBtn.classList.contains('liked')) {
      likeBtn.classList.remove('liked');
      sessionStorage.setItem('liked', 'false');
      // likeCount.innerHTML = parseInt(likeCount.innerHTML) - 1;
      getLikes();
      
    } else { // Sinon, ajouter un "j'aime"
      likeBtn.classList.add('liked');
      sessionStorage.setItem('liked', 'true');
      // likeCount.innerHTML = parseInt(likeCount.innerHTML) + 1;
      getLikes();
    }
  
    // Enregistrer le nombre de "j'aime" dans la base de données
    var xhr = new XMLHttpRequest();
    xhr.open('POST', '/api/likes/update_likes.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onreadystatechange = function() {
      if (xhr.readyState === 4 && xhr.status === 200) {
        console.log(xhr.responseText);
      }
    };
    xhr.send('like_count=' + likeCount.innerHTML);
  }
  
  // Fonction pour récupérer le nombre de "j'aime" depuis la base de données
  function getLikes() {
    var likeCount = document.getElementById('like-count');
    var xhr = new XMLHttpRequest();
    xhr.open('GET', '/api/likes/get_likes.php', true);
    xhr.onreadystatechange = function() {
      if (xhr.readyState === 4 && xhr.status === 200) {
        likeCount.innerHTML = xhr.responseText;
      }
    };
    xhr.send();
  }
  
  // Récupérer le nombre de "j'aime" initial
  getLikes();