# mealpro
Une app permettant de créer des recettes en ajoutant des ingrédients ainsi que leurs apports nutritionnels. 

## Accès privé

Après le premier déploiement de cette version, exécuter `bash config/setup-gate.sh`
dans le dépôt sur le VPS. Saisir deux fois un nouveau mot de passe. PHP CLI est requis.
La même commande permet de le changer. Le fichier `config/gate.local.php` contient
uniquement son empreinte et doit être lisible par PHP. Il est ignoré par Git.
Les mises à jour suivantes conservent la configuration.

## Connexion MySQL

Dans le dossier MealPro du VPS, exécuter `bash config/setup-database.sh` avec
PHP CLI et son extension `pdo_mysql`. Utiliser les identifiants de la base
existante. Pour MySQL sur la même machine, Entrée sélectionne TCP sur
`127.0.0.1:3306`. Pour un socket Unix, saisir son chemin absolu à la place de l’hôte.
Si PHP tourne dans un conteneur, exécuter la commande dans le même environnement
réseau que l’application et utiliser le nom du service MySQL.

Le script vérifie la connexion et les droits de lecture sur les cinq tables,
sans modifier la base. Il remplace `config/database.local.php` uniquement après
validation. Ce fichier contient le secret MySQL et reste hors de Git. PHP doit
pouvoir le lire. Vérifier son groupe avec `ls -l config/database.local.php`.
Si PHP tourne sous www-data et que le groupe est incorrect, exécuter
`sudo chgrp www-data config/database.local.php`. Conserver les permissions 640.
