<section class="hero-section black-background" id="hero-section">
    <div class="p-0 container-fluid hero position-relative">
        <div class="background-hero-wrapper">
            <img class="background-hero w-100" src="/public/images/websites/chemical_company.jpg">
        </div>

        <div class="hero-container">
            <h2 class="hero-text-title pb-5">Description</h2>
            <div class="hero-text">
                <p>Le site web SUMEXP est un site de <b>supervision</b> d'une unité de mélange expérimental.</p>
                <p>Ce site a pour but de pouvoir gérer les différentes <b>recettes</b> de mélanges chimiques, les différentes <b>formules</b> et <b>composants</b> associés, les différentes <b>actions</b> réalisables par la machine, ainsi que la création <b>d'ordre de mélanges</b> et la visualisation des <b>logs de mélanges</b>.</p>

                <p>Il s'agit donc globalement d'une <b>interface Web</b> pour permettre à un "Ingénieur Laboratoire" de <b>gérer deux bases deux données</b> : une base de données dite <b>"Froide"</b> pour les recettes, formules, composants, actions, bacs ainsi qu'une base de données dite <b>"Chaude"</b> pour les ordres et logs de mélanges.</p>

                <p>Sur un <b>Raspberry Pi</b> externe, via <b>l'interface Python</b>, on visualise et sélectionne les ordres de mélange récupérés du serveur grâce aux <b>API</b>. Une fois un ordre sélectionné et lancé, le Raspberry Pi transmet les pas de recette à <b>l'Arduino</b> qui pilote la machine qui effectue le mélange final.</p>
            </div>
        </div>
    </div>
</section>