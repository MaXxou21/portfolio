// Jquery usage for an navbar
// au chargement de la page
$(document).ready(function() {
    // fonction qui détecte le scroll de la page et qui ajoute une nouvelle barre de navigation
    function addScrolledClassToNav() {
        const android_nav = document.querySelector('#android-navbar');
        const triggerHeight = window.innerHeight * 0.1;

        const handleScroll = () => {
            if (window.scrollY > triggerHeight) {
                android_nav.classList.add('active');
            } else {
                android_nav.classList.remove('active');
            }
        };

        window.addEventListener('scroll', handleScroll);
    }

    addScrolledClassToNav();


    
    // fonction qui ajoute la classe active au lien de la barre de navigation correspondant à la page sur laquelle on se trouve
    function addActiveClassToNav(){
        var currentUrl = window.location.href;
        // extraire l'url après le nom de domaine
        var currentUrlLink = currentUrl.replace("https://mathysdev.fr/", "");
        var androidNav = document.querySelectorAll("#android-navbar .navbar-nav .a-container");
        
        androidNav.forEach(function(link) {
            var href = link.getAttribute("href");
            // Extraire l'url après "/"
            href = href.replace("/", "");

            if (currentUrlLink.includes(href)) {
                link.classList.add("active");
            }
        });
        // Si l'url est la racine du site, on ajoute la classe active au premier lien de la barre de navigation
        if (currentUrl == "https://mathysdev.fr/") {
            androidNav[0].classList.add("active");
        }
    }
    addActiveClassToNav();
    
});