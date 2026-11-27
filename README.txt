PALAIS BORJ BACCHOCHE - PHP / MySQL / Bootstrap

INSTALLATION (XAMPP):
1. Copiez le dossier palais_bacchoche dans C:\xampp\htdocs\
2. Ouvrez XAMPP Control Panel et démarrez Apache et MySQL.
3. Ouvrez http://localhost/phpmyadmin
4. Importez le fichier database.sql.
5. Ouvrez http://localhost/palais_bacchoche/create_admin.php et créez le compte admin.
6. IMPORTANT: après création, supprimez create_admin.php du dossier.
7. Accueil: http://localhost/palais_bacchoche/
   Connexion Admin: http://localhost/palais_bacchoche/login_admin.php
   Connexion utilisateurs: http://localhost/palais_bacchoche/login.php

Le fichier includes/db.php utilise la configuration XAMPP habituelle (root sans mot de passe).
Si votre MySQL est configuré autrement, modifiez les paramètres dans ce fichier.

Cette version comprend les inscriptions et connexions fonctionnelles, les rôles (admin,
createur, visiteur), le hashage des mots de passe et des dashboards de base.
La gestion des événements et des réservations n'est pas encore implémentée.
Bootstrap est chargé via CDN; une connexion Internet est requise pour son CSS/JS.
