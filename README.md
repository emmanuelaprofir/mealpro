# mealpro
Une app permettant de créer des recettes en ajoutant des ingrédients ainsi que leurs apports nutritionnels. 

## Accès privé

Après le premier déploiement de cette version, exécuter `bash config/setup-gate.sh`
dans le dépôt sur le VPS. Saisir deux fois un nouveau mot de passe. PHP CLI est requis.
La même commande permet de le changer. Le fichier `config/gate.local.php` contient
uniquement son empreinte et doit être lisible par PHP. Il est ignoré par Git.
Les mises à jour suivantes conservent la configuration.
