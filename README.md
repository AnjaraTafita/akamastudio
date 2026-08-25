# Akama Studio

Site vitrine responsive pour Akama Studio, agence digitale malagasy. Le site presente les services, les projets, les temoignages et un formulaire de contact.

## Fonctionnalites

- Page d'accueil avec sections hero, services, projets et temoignages
- Navigation par ancres vers les sections principales
- Bandeau de services avec animation marquee horizontale
- Animations d'apparition au chargement des sections
- Design responsive pour desktop, tablette et mobile
- Logos `logo2.png` dans la navbar et le footer
- Formulaire de contact avec validation PHP
- Enregistrement local des messages dans `messages.txt`
- Metadonnees SEO francophones et anglophones avec Open Graph et donnees structurees

## Technologies

- HTML5
- CSS3
- JavaScript natif
- PHP 8+
- Apache via XAMPP

Aucune installation npm ou dependance externe n'est necessaire. Les images distantes utilisees dans certaines sections proviennent d'Unsplash et necessitent une connexion Internet.

## Installation avec XAMPP

1. Installer XAMPP avec Apache active.
2. Placer le dossier `akama` dans `C:\xampp\htdocs\`.
3. Demarrer Apache depuis le panneau de controle XAMPP.
4. Ouvrir le site dans un navigateur :

   `http://localhost/akama/`

Le formulaire ne doit pas etre teste en ouvrant directement `index.php` depuis l'explorateur de fichiers. PHP et la requete `fetch` doivent passer par Apache.

## Structure du projet

```text
akama/
|-- index.php                 Page principale
|-- process.php               Traitement du formulaire de contact
|-- messages.txt              Messages enregistres localement
|-- README.md                 Documentation du projet
|-- .htaccess                 Configuration Apache et protection locale
`-- assets/
    |-- css/
    |   `-- style.css          Styles et animations
    |-- images/
    |   |-- logo1.png
    |   |-- logo2.png
    |   `-- photo.png
    `-- js/
        `-- script.js         Envoi asynchrone du formulaire
```

## Formulaire de contact

Le formulaire envoie les champs suivants en `POST` vers `process.php` :

- `name` : nom du contact, obligatoire
- `email` : adresse email valide, obligatoire
- `project` : type de projet, obligatoire
- `budget` : budget estime, facultatif

Les messages sont ajoutes a `messages.txt` avec la date, le nom, l'email, le projet et le budget. Le dossier du projet doit etre accessible en ecriture par Apache.

L'adresse de contact affichee sur le site est : `hello@akama-studio.com`.

## Personnalisation

- Modifier le contenu et les sections dans `index.php`.
- Modifier les couleurs, espacements, responsive design et animations dans `assets/css/style.css`.
- Modifier le comportement d'envoi du formulaire dans `assets/js/script.js`.
- Remplacer le logo en modifiant la reference `assets/images/logo2.png` dans `index.php`.
- Adapter les metadonnees SEO dans le `<head>` de `index.php` lorsque le domaine public sera connu.

## Deploiement

Le site ne necessite ni compilation ni installation de paquets. Il suffit d'un hebergement avec Apache et PHP 8 ou superieur.

### Hebergement mutualise ou VPS

1. Creer un dossier de site dans le repertoire public de l'hebergement, par exemple `public_html/`.
2. Envoyer tous les fichiers du projet, y compris le fichier cache `.htaccess`.
3. Verifier que `index.php` est dans le dossier racine du site.
4. Donner au serveur PHP le droit d'ecrire dans `messages.txt`.
5. Ouvrir le domaine et tester le formulaire depuis une URL en `https://`.

Le fichier `.htaccess` selectionne automatiquement `index.php`, desactive l'affichage du contenu des dossiers et bloque l'acces direct a `messages.txt`.

### Avec XAMPP en local

1. Copier le dossier dans `C:\xampp\htdocs\`.
2. Demarrer Apache dans XAMPP.
3. Tester avec `http://localhost/akama/`.

### Checklist avant mise en ligne

- Activer HTTPS et rediriger HTTP vers HTTPS chez l'hebergeur.
- Remplacer les URLs locales par le domaine public dans les metadonnees SEO.
- Ajouter une URL canonique et des liens `hreflang` uniquement si une vraie version anglaise existe.
- Tester le formulaire avec une adresse email valide.
- Sauvegarder regulierement `messages.txt` ou remplacer ce stockage par une base de donnees.
- Verifier que `messages.txt` n'est pas telechargeable depuis le navigateur.

## SEO

Le `<head>` contient un titre et une description qui ciblent les recherches francophones et anglophones autour des agences digitales a Madagascar. Il contient egalement les balises Open Graph, Twitter Card, robots, auteur et un schema JSON-LD `ProfessionalService`.

Avant la mise en production, renseigner le domaine public pour ajouter une URL canonique et des liens `hreflang` vers une eventuelle version anglaise. Ces valeurs ne sont pas incluses ici, car le domaine du site n'est pas encore defini.

## Verification rapide

Pour verifier que PHP fonctionne depuis le dossier du projet :

```powershell
php -l process.php
```

Pour tester le site, utiliser toujours `http://localhost/akama/` avec Apache demarre.
