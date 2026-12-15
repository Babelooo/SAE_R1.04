# E-portfolio – Julien GONON

Site personnel réalisé dans le cadre de la **SAÉ 1.04** du BUT Réseaux & Télécommunications (1re année). Il présente mon parcours, mes projets et mes compétences, avec mes apprentissages critiques analysés selon le modèle de Gibbs.

## Pages du site

| Page | Adresse | Contenu |
|---|---|---|
| Accueil | `/` | Présentation et accès rapides |
| CV | `/cv` | Parcours, formation et compétences |
| Portfolio | `/portfolio` | Apprentissages critiques, preuves et réflexions (Gibbs) |
| Projets | `/projets` | Mes réalisations, dont mon robot à chenilles |
| Loisirs | `/loisirs` | Mes passions en dehors du réseau |
| Télécharger le CV | `/contact` | Formulaire (nom, prénom, email), puis téléchargement du CV en PDF |

## Fonctionnalités

- Formulaire avec validation des champs avant le téléchargement du CV
- Mode clair / mode nuit
- Affichage adapté aux ordinateurs et aux téléphones
- Preuves de compétences consultables en PDF

## Technologies

- PHP 8.2 ou plus et **Symfony 7.4**
- Twig (templates) et AssetMapper (CSS et JavaScript)
- Bootstrap 6 (thème Bootswatch Flatly) et CSS personnalisé

## Installation

Prérequis : [PHP 8.2+](https://www.php.net/downloads), [Composer](https://getcomposer.org/) et la [CLI Symfony](https://symfony.com/download).

```bash
# 1. Récupérer le projet
git clone <adresse-du-dépôt>
cd SAE_1.04

# 2. Installer les dépendances
composer install

# 3. Lancer le serveur
symfony server:start
```

Le site est alors disponible sur `https://127.0.0.1:8000` (l'adresse exacte s'affiche dans le terminal).

Aucune base de données n'est nécessaire.

## Structure du projet

```
├── assets/styles/app.css          # Styles personnalisés
├── public/
│   ├── img/                       # Images du site
│   ├── preuves/                   # PDF de preuve des AC
│   └── CV_julien.pdf              # CV téléchargeable
├── src/Controller/
│   └── PortailController.php      # Routes et formulaire
└── templates/
    ├── base.html.twig             # Menu et pied de page communs
    └── portail/                   # Une page = un template
```

## Modifier le contenu

- **Un texte ou une page** : modifier le fichier correspondant dans `templates/portail/`.
- **Les couleurs** : modifier les variables en haut de `assets/styles/app.css`.
- **Le CV** : remplacer `public/CV_julien.pdf` en gardant le même nom.
- **Une image** : l'ajouter dans `public/img/`, puis l'appeler avec `/img/nom_du_fichier.jpg`.

Après une modification, recharger la page avec `Ctrl + F5`.

## Crédits et licence

- Images : [Pixabay](https://pixabay.com/fr/) (libres de droits) et photos personnelles.
- Contenu du site : © Julien GONON, sous licence [CC BY-NC-ND 4.0](https://creativecommons.org/licenses/by-nc-nd/4.0/deed.fr) (partage autorisé avec mention de l'auteur, sans modification et sans usage commercial).

## Auteur

**Julien GONON** – étudiant en BUT R&T, groupe TP A2
GitHub : [babelooo](https://github.com/babelooo)