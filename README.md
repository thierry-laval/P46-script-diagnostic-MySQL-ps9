# ![left 100%](https://raw.githubusercontent.com/thierry-laval/archives/master/images/logo-portfolio.png "Un bien beau logo !")

## Auteur

👤 &nbsp; **Thierry LAVAL** [🇫🇷 Contactez-moi 🇬🇧](mailto:contact@thierrylaval.dev)

* Github: [@Thierry Laval](https://github.com/thierry-laval)  
* LinkedIn: [@Thierry Laval](https://www.linkedin.com/in/thierry-laval)  
* Visitez ==> 🏠 [Site Web](https://thierrylaval.dev)

***

### 📎 Projet : Script de diagnostic MySQL pour PrestaShop 9

_`Début du projet le 05/09/2025`_

***

### Description

#### 🧩 Script PHP de diagnostic MySQL pour PrestaShop 9

Ce script PHP permet de **tester automatiquement les variables MySQL critiques** utilisées par PrestaShop 9 (`wait_timeout`, `max_allowed_packet`, etc.) et de générer un **rapport clair en HTML**.  
Il est conçu pour diagnostiquer les problèmes de configuration MySQL sur un hébergement **mutualisé** ou **dédié**.

#### 🎯 Pourquoi j’ai créé ce script ?

Suite à des erreurs de déconnexion MySQL et de requêtes trop volumineuses constatées sous PrestaShop 9, il était nécessaire de vérifier rapidement les réglages du serveur.  
Ce script me permet de générer un rapport simple à envoyer à l’hébergeur pour demander l’ajustement des paramètres.

##### 🔁 Fonctionnement

* Récupère les paramètres MySQL depuis la configuration (`parameters.php`)  
* Vérifie les variables critiques côté serveur  
* Compare avec les **valeurs recommandées pour Prestashop 9**  
* Génère un tableau lisible (OK ✅ / Trop faible ⚠) avec explications  

***

### Prérequis

* PHP 7.4+  
* Accès à la base de données MySQL de PrestaShop 9  
* Identifiants de connexion disponibles dans `app/config/parameters.php`  

***

### Installation

1. Clonez ce dépôt ou téléchargez les fichiers  
2. Placez le script `check_mysql_ps9.php` à la racine de votre PrestaShop 9 (là où se trouvent `app/`, `modules/`, `themes/`)  
3. Modifiez les identifiants MySQL si nécessaire :

```php
$db_host = '127.0.0.1';
$db_port = ''; // vide = port par défaut (3306)
$db_name = 'NOM_BASE';
$db_user = 'UTILISATEUR';
$db_pass = 'MOT_DE_PASSE';
```

### Usage

**Lancez le script via un navigateur web :**

```php
https://votre-domaine.fr/check_mysql_ps9.php
```

Un rapport HTML s’affichera avec l’état de chaque variable MySQL critique.

### 📦 Variables vérifiées

| Variable                  | Minimum recommandé | Description                                                 |
|---------------------------|-------------------:|-------------------------------------------------------------|
| `wait_timeout`            |                ... | Temps d’inactivité avant qu’une connexion MySQL soit coupée |
| `interactive_timeout`     |                ... | Timeout pour sessions interactives                          |
| `max_allowed_packet`      |     16M (16777216) | Taille maximale des requêtes SQL                            |
| `innodb_buffer_pool_size` |   128M (134217728) | Mémoire tampon InnoDB                                       |
| `tmp_table_size`          |     16M (16777216) | Taille max des tables temporaires                           |
| `max_heap_table_size`     |     16M (16777216) | Taille max des tables MEMORY                                |

#### Exemple de sortie

Diagnostic MySQL complet pour Prestashop 9

| Variable                   | Valeur      | État                       | Description                         |
|----------------------------|------------:|----------------------------|-------------------------------------|
| `wait_timeout`             |40           | ⚠ Trop faible !            |Temps d’inactivité avant déconnexion |
| `max_allowed_packet`       |1073741824   | ✅ OK                      |Taille maximale des requêtes.        |
| `innodb_buffer_pool_size`  |67108864     | ⚠ Trop faible !            |Mémoire tampon InnoDB recommandée.   |

### Limitations

* Ce script est uniquement à but de diagnostic
* Il n’applique aucune modification côté serveur
* Supprimez-le après usage pour des raisons de sécurité (il contient vos identifiants DB)

***

## Contributions bienvenues

* Forkez le projet  
* Créez une branche pour vos modifications (`git checkout -b feature/ma-fonctionnalite`)  
* Commitez vos changements (`git commit -am 'Ajout d'une fonctionnalité'`)  
* Pushez sur votre branche (`git push origin feature/ma-fonctionnalite`)  
* Ouvrez une Pull Request  

***

## 📝 Licence

Ce projet est sous licence MIT.

Copyright © 2025 Thierry Laval

***

## €€€ Soutenez-moi

Si ce projet vous plaît, n’hésitez pas à me soutenir :

<a href="https://paypal.me/thierrylaval01?country.x=FR&locale.x=fr_FR" target="_blank">  
  <img src="https://www.paypalobjects.com/digitalassets/c/website/logo/full-text/pp_fc_hl.svg" alt="Soutiens-moi !" height="35" width="150">  
</a>

[Voir mon travail](https://github.com/thierry-laval)

***

### ♥ Love Markdown

Donnez une ⭐️ si ce projet vous plaît !

<span style="font-family:Papyrus; font-size:4em;">FAN DE GITHUB !</span>

<a href="#">  
  <img src="https://github.com/thierry-laval/P00-mes-archives/blob/master/images/octocat-oley.png" height="300">  
</a>

**[⬆ Retour en haut](#auteur)**  
