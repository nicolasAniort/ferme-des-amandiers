<?php include 'partials/header.php'; ?>

<main>

    <!-- ==============================
         SECTION HERO
    ================================== -->
    <section class="hero" id="hero">
        <div class="hero-overlay">
            <div class="hero-content">
                <h1>Des légumes cultivés avec passion,<br>vendus directement à la ferme</h1>
                <p>Mercredi et samedi, venez découvrir nos paniers de saison en drive fermier.</p>
                <a href="produits.php" class="btn">Voir nos produits</a>
            </div>
        </div>
    </section>

    <!-- ==============================
         SECTION PRÉSENTATION DE LA FERME
    ================================== -->
    <section class="section presentation" id="presentation">
        <div class="section-inner two-cols">
            <div class="col-text">
                <h2>La Ferme des Amandiers</h2>
                <p>
                    Nichée au cœur de la Provence, la Ferme des Amandiers cultive depuis plus de 15 ans
                    des fruits et légumes de qualité, dans le respect des saisons et de la terre.
                </p>
                <p>
                    Ici, pas d'intermédiaires : vous achetez directement ce qui a poussé dans nos champs.
                    Nos légumes sont récoltés le matin même pour garantir fraîcheur et saveur.
                </p>
                <ul class="valeurs-list">
                    <li>🌱 Agriculture raisonnée, sans pesticides de synthèse</li>
                    <li>🤝 Vente directe producteur–consommateur</li>
                    <li>🌍 Circuit court, impact carbone réduit</li>
                </ul>
            </div>
            <div class="col-image">
                <img src="assets/img/la-ferme.jpg" alt="Vue de la Ferme des Amandiers">
            </div>
        </div>
    </section>

    <!-- ==============================
         SECTION À PROPOS DE SANDRINE
    ================================== -->
    <section class="section a-propos bg-creme" id="a-propos">
        <div class="section-inner two-cols reverse">
            <div class="col-image">
                <img src="assets/img/sandrine.jpg" alt="Sandrine, maraîchère à la Ferme des Amandiers" class="portrait">
            </div>
            <div class="col-text">
                <h2>Rencontrez Sandrine</h2>
                <p>
                    Passionnée par la terre depuis son enfance, Sandrine a repris la ferme familiale
                    il y a quinze ans. Chaque matin, elle parcourt ses rangs de légumes avec la même
                    fierté et le même soin.
                </p>
                <p>
                    <em>« Ce que j'aime dans la vente directe, c'est ce lien avec mes clients.
                    Ils savent qui a cultivé leurs légumes, comment, et pourquoi. »</em>
                </p>
                <p>— Sandrine, maraîchère</p>
            </div>
        </div>
    </section>

    <!-- ==============================
         SECTION COMMENT ÇA MARCHE
    ================================== -->
    <section class="section fonctionnement" id="fonctionnement">
        <div class="section-inner">
            <h2 class="text-center">Comment ça marche ?</h2>
            <p class="section-intro text-center">
                Le drive fermier, c'est simple, local et savoureux.
            </p>

            <div class="etapes-grid">
                <div class="etape">
                    <div class="etape-numero">1</div>
                    <h3>Consultez les produits</h3>
                    <p>
                        Visitez la page <a href="produits.php">Nos Produits</a> pour découvrir
                        ce qui est disponible cette semaine, selon la saison et le jour de vente.
                    </p>
                </div>

                <div class="etape">
                    <div class="etape-numero">2</div>
                    <h3>Venez chercher votre panier</h3>
                    <p>
                        Rendez-vous directement à la ferme le mercredi (9h–12h) ou
                        le samedi (9h–13h). Pas besoin de réservation !
                    </p>
                </div>

                <div class="etape">
                    <div class="etape-numero">3</div>
                    <h3>Profitez de la fraîcheur</h3>
                    <p>
                        Dégustez des légumes récoltés le matin même,
                        cultivés à deux pas de chez vous.
                    </p>
                </div>
            </div>
        </div>
    </section>

</main>

<?php include 'partials/footer.php'; ?>
