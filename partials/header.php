<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ferme des Amandiers</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
</head>
<body>

<header class="site-header">
    <div class="header-inner">
        <div class="site-logo">
            <a href="index.php">
                <span class="logo-icon">🌿</span>
                <span class="logo-text">Ferme des Amandiers</span>
            </a>
        </div>

        <button class="burger" id="burgerBtn" aria-label="Ouvrir le menu">
            <span></span><span></span><span></span>
        </button>

        <nav class="main-nav" id="mainNav">
            <ul>
                <li><a href="index.php">Accueil</a></li>
                <li><a href="produits.php">Nos Produits</a></li>
            </ul>
        </nav>
    </div>
</header>

<script>
    const burgerBtn = document.getElementById('burgerBtn');
    const mainNav   = document.getElementById('mainNav');
    burgerBtn.addEventListener('click', () => {
        mainNav.classList.toggle('open');
        burgerBtn.classList.toggle('active');
    });
</script>
