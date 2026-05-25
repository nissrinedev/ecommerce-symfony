Projet Symfony - ecommerce_project
nom complet: belmir nissrine
groupe:4GI-D
Dépôt GitHub : ecommerce-symfony
Pour commencer, j’ai cloné le projet depuis GitHub avec la commande :
    git clone
Ensuite, j’ai installé les dépendances avec :
    composer install
Après cela, j’ai configuré le fichier .env afin de renseigner les informations de connexion à la base de données MySQL.
J’ai créé la base de données avec la commande :
    php bin/console doctrine:database:create
Puis, j’ai exécuté les migrations avec :
    php bin/console doctrine:migrations:migrate
Ces migrations ont permis de créer les principales tables du projet:
    category
    product
    user
Pour lancer le projet en local, j’avais le choix entre deux commandes:
    symfony server:start
    php -S localhost:8000 -t public/
Fonctionnalités du projet
    Gestion des produits
    Gestion des catégories
    Système d’inscription et de connexion
    Panier utilisant les sessions Symfony
Entités principales
    Product
    Category
    User