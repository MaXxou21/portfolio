$(document).ready(function() {
    // Récupérer l'ID de la barre de progression du scroll "scroll-track"
    var progress = document.getElementById('scroll-track');
    // Calculer le pourcentage de progression du scroll
    function calculateScrollDistance() {
        var scrollDistance = (window.scrollY / (document.body.offsetHeight - window.innerHeight)) * 100;
        return scrollDistance;
    }
    // Mettre à jour la "width" de la barre de progression du scroll "scroll-track"
    function updateProgress() {
        var scrollDistance = calculateScrollDistance();
        progress.style.width = scrollDistance + '%';
    }

    // Mettre à jour la barre de progression du scroll "scroll-track" lors du scroll
    window.addEventListener('scroll', updateProgress);



    function displayScrollTopBtn() {
        const ScrollBtn = document.querySelector('#scroll-to-top');
        const triggerHeight = window.innerHeight * 0.4;

        const handleScroll = () => {
            if (window.scrollY > triggerHeight) {
                ScrollBtn.classList.add('active');
            } else {
                ScrollBtn.classList.remove('active');
            }
        };

        window.addEventListener('scroll', handleScroll);
    }

    displayScrollTopBtn();


    function displaySocialMediaLinks() {
        const socialLinksContainer = document.querySelector('#social-link-container');
        const triggerHeight = window.innerHeight * 0.4;

        const handleScroll = () => {
            if (window.scrollY > triggerHeight) {
                socialLinksContainer.classList.add('active');
            } else {
                socialLinksContainer.classList.remove('active');
            }
        };

        window.addEventListener('scroll', handleScroll);
    }

    displaySocialMediaLinks();


    // Récupérer l'icon de la navbar 
    const navIcon = document.querySelector('.navbar-logo');
    // Changer l'attribut "src" de l'icon de la navbar
    // si url = projets-caches/projet-X
    if (window.location.pathname.includes('projets-caches/')) {
        navIcon.src = '/public/images/logo-white-navbar.png';
    }
    

});