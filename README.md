# Palais Borj Bacchoche

Plateforme web PHP/MySQL/Bootstrap pour le Palais Borj Bacchoche.

## Installation sous WAMP
1. Copier le dossier `palais_bacchoche` dans `C:\wamp64\www\`.
2. Lancer WAMP et vérifier que Apache et MySQL sont démarrés.
3. Ouvrir `http://localhost/phpmyadmin`.
4. Importer `database.sql`.
5. Vérifier la configuration de `includes/db.php` (MySQL local, utilisateur `root`, mot de passe vide par défaut).
6. Ouvrir `http://localhost/palais_bacchoche/create_admin.php` et créer le compte administrateur.
7. **Supprimer `create_admin.php` après la création du compte admin.**
8. Accueil : `http://localhost/palais_bacchoche/`

## Pages
- `index.php` : accueil
- `register.php` : inscription
- `login.php` : connexion visiteur/créateur
- `login_admin.php` : connexion admin
- `forgot_password.php` et `reset_password.php` : récupération/réinitialisation du mot de passe (lien local de test)
- `dashboard_admin.php`, `dashboard_createur.php`, `dashboard_visiteur.php` : espaces de base
- `logout.php` : déconnexion

## Base de données
Le fichier `database.sql` crée `users` et `password_resets`.

## État actuel
Cette version contient les fonctionnalités de base d'inscription/connexion, la gestion des rôles, des dashboards de base et la récupération du mot de passe avec token. La gestion complète des événements et réservations n'est pas encore implémentée. Bootstrap est chargé via CDN, donc une connexion Internet est nécessaire pour ses ressources.

## GitHub
Ne publiez pas de données réelles, mots de passe, identifiants ou informations personnelles. Pour un dépôt public, vérifiez particulièrement `includes/db.php` et les données SQL.
