# LeBonEtudiant

> **Important — Mise à jour de la base de données (phpMyAdmin)**  
> Pensez à exécuter la requête SQL suivante avant de lancer le projet :
>
> ```sql
> ALTER TABLE etudiant 
> ADD COLUMN email_public TINYINT(1) NOT NULL DEFAULT 0 AFTER email;
> ```

## Architecture Front-End

Voici l'organisation des fichiers pour la partie front-end du projet :

* **`src/view/`** : Contient les vues principales (structure HTML classique avec l'extension `.php`).
  * *Note : La balise `<link>` pour le CSS ainsi que le titre (`<title>`) de chaque page sont gérés directement via la fonction `render`.*
* **`assets/css/`** : Dossier regroupant toutes les feuilles de style CSS.
* **`templates/partials/`** : Contient le `header` et le `footer` (inclus automatiquement sur l'ensemble des pages du site).
