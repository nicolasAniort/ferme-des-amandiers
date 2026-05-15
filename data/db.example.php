<?php
// =========================================================
// FICHIER MODÈLE — copier en db.php et adapter les valeurs
// =========================================================
$host   = 'localhost';          // Serveur MySQL
$dbname = 'fermeDesAmandiers';  // Nom de la base de données
$user   = 'root';               // Utilisateur MySQL (XAMPP : root)
$pass   = '';                   // Mot de passe (XAMPP : vide par défaut)

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
?>
