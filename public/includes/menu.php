<nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
    <div class="container-fluid navbar-container p-0">

        <a class="navbar-brand d-flex" href="/accueil">
            <div class="img-menu-container-index">
                <?php if (isset($page) && $page === 'accueil') { ?>
                    <img src="/public/images/logo-white-navbar.png" alt="Logo" class="img-menu img-menu-1 navbar-logo">
                <?php } else { ?>
                    <img src="/public/images/logo-black-navbar.png" alt="Logo" class="img-menu img-menu-1 navbar-logo">
                <?php } ?>
            </div>
            <span class="navbar-title">MathysDev</span>
        </a>

        <button data-bs-toggle="collapse" class="navbar-toggler" data-bs-target="#navbarResponsive" aria-label="Bouton du menu">
            <label for="burger" class="burger">
                <input id="burger" type="checkbox">
                <span></span>
                <span></span>
                <span></span>
            </label>
        </button> 

        <div class="collapse navbar-collapse" id="navbarResponsive">
            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link hover-underline-animation" href="/decouvrir">Découvrir</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link hover-underline-animation" href="/contacter">Contacter</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link hover-underline-animation" href="/a-propos">A propos</a>
                </li>
                <!--
                <li class="nav-item opacity-25">
                    <a class="nav-link hover-underline-animation" href="#">Prix</a>
                </li>
                -->

            </ul>
        </div>

    </div>
</nav>


<nav class="android-navbar" id="android-navbar">
    <div class="container-fluid p-0">

        <ul class="navbar-nav nav-container">

            <li>
                <a class="a-container" href="/accueil">
                    <img src="/public/images/icons/home.png" alt="Accueil" class="img-menu img-menu-1 navbar-logo">
                    <img src="/public/images/icons/home-filled.png" alt="Accueil" class="img-menu img-menu-2 navbar-logo">
                </a>
            </li>
            <li>
                <a class="a-container" href="/decouvrir">
                    <img src="/public/images/icons/thunder.png" alt="Découvrir" class="img-menu img-menu-1 navbar-logo">
                    <img src="/public/images/icons/thunder-filled.png" alt="Découvrir" class="img-menu img-menu-2 navbar-logo">
                </a>
            </li>
            <li>
                <a class="a-container" href="/contacter">
                    <img src="/public/images/icons/message.png" alt="Contact" class="img-menu img-menu-1 navbar-logo">
                    <img src="/public/images/icons/message-filled.png" alt="Contact" class="img-menu img-menu-2 navbar-logo">
                </a>
            </li>
            <li>
                <a class="a-container" href="/a-propos">
                    <img src="/public/images/icons/user.png" alt="A Propos" class="img-menu img-menu-1 navbar-logo">
                    <img src="/public/images/icons/user-filled.png" alt="A propos" class="img-menu img-menu-2 navbar-logo">
                </a>
            </li>
            <li>
                <a class="a-container" href="#">
                    <div class="scroll-to-top-container">
                        <img src="/public/images/icons/angle-small-up.png" alt="Scroll to top" class="navbar-logo scroll-to-top">
                    </div>
                    <!--
                    <img src="/public/images/icons/credit-card.png" alt="pricing" class="img-menu img-menu-1 navbar-logo opacity-25">
                    <img src="/public/images/icons/credit-card-filled.png" alt="pricing" class="img-menu img-menu-2 navbar-logo opacity-25">
                    -->
                </a>
            </li>

        </ul>

    </div>
</nav>