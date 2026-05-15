<?php
// =============================================
// Connexion à la base de données
// =============================================
require_once 'data/db.php';

// =============================================
// Détermination de la saison courante
// =============================================
$mois = (int) date('m');

if ($mois >= 3 && $mois <= 5) {
    $saisonCourante = 'Printemps';
} elseif ($mois >= 6 && $mois <= 8) {
    $saisonCourante = 'Été';
} elseif ($mois >= 9 && $mois <= 11) {
    $saisonCourante = 'Automne';
} else {
    $saisonCourante = 'Hiver';
}

// =============================================
// Requête SQL : produits de la saison courante
// avec leurs jours de disponibilité
// =============================================
$sql = "
    SELECT
        p.id,
        p.nom,
        p.description,
        p.image_url,
        s.nom AS saison,
        GROUP_CONCAT(j.nom SEPARATOR ', ') AS jours
    FROM produits p
        LEFT JOIN saisons s ON p.saison_id = s.id
        LEFT JOIN produit_jour pj ON p.id = pj.produit_id
        LEFT JOIN jours j ON pj.jour_id = j.id
    WHERE s.nom = :saison
    GROUP BY p.id
    ORDER BY p.nom ASC
";

$stmt = $pdo->prepare($sql);
$stmt->bindParam(':saison', $saisonCourante, PDO::PARAM_STR);
$stmt->execute();
$produits = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include 'partials/header.php'; ?>

<main>

    <!-- ==============================
         EN-TÊTE DE LA PAGE PRODUITS
    ================================== -->
    <section class="section produits-header text-center">
        <h1>Nos produits de saison</h1>
        <p class="section-intro">
            Découvrez les légumes disponibles cette semaine à la ferme — récoltés le matin,
            vendus directement par Sandrine.
        </p>
        <p class="saison-badge">🌿 Saison actuelle : <strong><?= htmlspecialchars($saisonCourante) ?></strong></p>
    </section>

    <!-- ==============================
         BOUTONS DE FILTRAGE
    ================================== -->
    <section class="section filtres text-center">
        <p>Filtrer par jour de vente :</p>
        <div class="filtres-groupe">
            <button class="btn-filtre active" data-filtre="tous">Tous</button>
            <button class="btn-filtre" data-filtre="mercredi">🗓 Mercredi</button>
            <button class="btn-filtre" data-filtre="samedi">🗓 Samedi</button>
        </div>
    </section>

    <!-- ==============================
         GRILLE DES PRODUITS
    ================================== -->
    <section class="section produits-grille">

        <?php if (empty($produits)): ?>
            <p class="text-center">Aucun produit disponible pour la saison actuelle.</p>
        <?php else: ?>

            <div class="produits-container">
                <?php foreach ($produits as $produit):
                    // Transforme "mercredi, samedi" → "mercredi samedi" pour data-jour
                    $joursClasses = strtolower(str_replace(', ', ' ', $produit['jours'] ?? ''));
                ?>
                <div class="produit-card" data-jour="<?= htmlspecialchars($joursClasses) ?>">
                    <div class="produit-image">
                        <img
                            src="<?= htmlspecialchars($produit['image_url']) ?>"
                            alt="<?= htmlspecialchars($produit['nom']) ?>"
                            loading="lazy"
                        >
                    </div>
                    <div class="produit-infos">
                        <h2><?= htmlspecialchars($produit['nom']) ?></h2>
                        <p class="produit-description"><?= htmlspecialchars($produit['description']) ?></p>
                        <div class="produit-meta">
                            <span class="tag-saison">🍃 <?= htmlspecialchars($produit['saison']) ?></span>
                            <?php
                                // Affiche les jours avec une icône par jour
                                $joursArr = explode(', ', $produit['jours'] ?? '');
                                foreach ($joursArr as $jour):
                            ?>
                                <span class="tag-jour"><?= htmlspecialchars(ucfirst(trim($jour))) ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

        <?php endif; ?>
    </section>

</main>

<?php include 'partials/footer.php'; ?>

<!-- =============================================
     SCRIPT JS : Filtrage dynamique par jour
================================================ -->
<script>
    // Sélectionner tous les boutons de filtre et toutes les cartes
    const boutonsFiltre = document.querySelectorAll('[data-filtre]');
    const cartesProduits = document.querySelectorAll('.produit-card');

    boutonsFiltre.forEach(bouton => {
        bouton.addEventListener('click', () => {
            // 1. Mettre à jour l'état actif du bouton
            boutonsFiltre.forEach(b => b.classList.remove('active'));
            bouton.classList.add('active');

            // 2. Lire la valeur du filtre (tous / mercredi / samedi)
            const filtre = bouton.getAttribute('data-filtre');

            // 3. Afficher ou masquer chaque carte selon le filtre
            cartesProduits.forEach(carte => {
                const joursDisponibles = carte.getAttribute('data-jour'); // ex: "mercredi samedi"

                if (filtre === 'tous' || joursDisponibles.includes(filtre)) {
                    carte.classList.remove('hidden');
                } else {
                    carte.classList.add('hidden');
                }
            });
        });
    });
</script>
