# 🌿 Ferme des Amandiers — Site Vitrine

Site vitrine dynamique pour la Ferme des Amandiers, réalisé en PHP / MySQL / HTML / CSS / JS natif.

## Structure du projet

```
fermeDesAmandiers/
├── assets/
│   ├── css/style.css          ← Tous les styles (palette, responsive)
│   └── img/                   ← Images (hero, portraits, produits)
├── data/
│   ├── db.php                 ← Connexion PDO (NE PAS commiter !)
│   └── db.example.php         ← Modèle à copier
├── partials/
│   ├── header.php             ← En-tête + navigation
│   └── footer.php             ← Pied de page
├── wireframe/                 ← Maquettes HTML de référence
├── index.php                  ← Page d'accueil
├── produits.php               ← Page produits dynamique
├── fermedesamandiers.sql      ← Script de création de la BDD
└── README.md
```

---

## 🚀 Mise en place locale (XAMPP)

### 1. Installer XAMPP

Télécharger depuis https://www.apachefriends.org/fr/index.html  
Lancer Apache et MySQL depuis le panneau de contrôle XAMPP.

### 2. Placer le projet

```
# Windows
Copier le dossier dans : C:\xampp\htdocs\fermeDesAmandiers

# macOS
Copier le dossier dans : /Applications/XAMPP/htdocs/fermeDesAmandiers
```

Accéder au site : http://localhost/fermeDesAmandiers

### 3. Créer la base de données

1. Ouvrir http://localhost/phpmyadmin
2. Créer une nouvelle base : `fermeDesAmandiers`
3. Sélectionner la base → onglet **Importer**
4. Choisir le fichier `fermedesamandiers.sql` → Exécuter

### 4. Configurer la connexion

```bash
# Copier le fichier modèle
cp data/db.example.php data/db.php
```

Éditer `data/db.php` si nécessaire (les valeurs par défaut fonctionnent avec XAMPP standard).

### 5. Vérifier

Ouvrir http://localhost/fermeDesAmandiers → la page d'accueil s'affiche.  
Cliquer sur "Nos Produits" → les produits de saison s'affichent.

---

## 📁 Versionnement GitHub

### Initialisation (première fois)

```bash
cd /chemin/vers/fermeDesAmandiers

# Initialiser Git
git init
git branch -M main

# Première sauvegarde
git add .
git commit -m "feat: initialisation du projet Ferme des Amandiers"

# Lier à GitHub (remplacer par votre URL)
git remote add origin https://github.com/VOTRE_USERNAME/ferme-des-amandiers.git
git push -u origin main
```

### Workflow quotidien

```bash
git add .
git commit -m "feat: description de ce que tu as fait"
git push
```

### Bonnes pratiques de commit

| Préfixe  | Usage                          |
|----------|-------------------------------|
| `feat:`  | Nouvelle fonctionnalité        |
| `fix:`   | Correction de bug              |
| `style:` | Modification CSS uniquement    |
| `refactor:` | Réécriture de code         |
| `docs:`  | Modification du README         |

> ⚠️ `data/db.php` est dans `.gitignore` — ne jamais commiter les identifiants.

---

## 🌐 Déploiement sur serveur distant

### Option A — FTP / SFTP (hébergement mutualisé, ex. OVH, Infomaniak)

**Depuis VS Code avec l'extension FTP-Simple ou SFTP :**

1. Installer l'extension **SFTP** (auteur : Natizyskunk) dans VS Code
2. Créer `.vscode/sftp.json` :

```json
{
    "name": "Serveur Ferme des Amandiers",
    "host": "ftp.votre-domaine.com",
    "protocol": "sftp",
    "port": 22,
    "username": "votre_identifiant",
    "remotePath": "/www/fermeDesAmandiers",
    "uploadOnSave": false,
    "ignore": [".git", ".gitignore", "node_modules", "data/db.php"]
}
```

3. `Ctrl+Shift+P` → **SFTP: Upload Project**

**Pour la base de données distante :**
- Se connecter à phpMyAdmin distant (fourni par l'hébergeur)
- Importer `fermedesamandiers.sql`
- Adapter `data/db.php` avec les identifiants distants

### Option B — SSH + Git (VPS, ex. DigitalOcean, Hetzner)

```bash
# Sur le serveur (une seule fois)
ssh user@votre-serveur.com
cd /var/www/html
git clone https://github.com/VOTRE_USERNAME/ferme-des-amandiers.git fermeDesAmandiers
cd fermeDesAmandiers
cp data/db.example.php data/db.php
nano data/db.php   # adapter les identifiants MySQL

# Importer la BDD
mysql -u root -p fermeDesAmandiers < fermedesamandiers.sql

# Pour les mises à jour suivantes (depuis le serveur)
git pull origin main
```

### Option C — GitHub Actions (CI/CD automatique)

Créer `.github/workflows/deploy.yml` pour déploiement automatique à chaque `push`.  
(Configuration avancée — à mettre en place quand l'hébergement est choisi.)

---

## 🧪 Checklist avant mise en production

- [ ] Tous les produits s'affichent correctement selon la saison
- [ ] Le filtre Mercredi / Samedi fonctionne
- [ ] Le site est responsive (mobile, tablette, desktop)
- [ ] Aucun `console.log` ni `var_dump` laissé dans le code
- [ ] `db.php` n'est PAS dans le dépôt Git
- [ ] Les images se chargent correctement
- [ ] Le menu burger fonctionne sur mobile

---

## 📞 Contact

**Ferme des Amandiers** — Sandrine  
Chemin de la Plaine, 13220 Châteauneuf-les-Martigues  
📞 06 12 34 56 78 | ✉️ sandrine@fermedesamandiers.fr
