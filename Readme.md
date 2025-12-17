##  TP  1 

Goujat Ange-marie

##  Fonctionnalités

###  Utilisateurs
- **Inscription & Connexion** : Gestion sécurisée des comptes avec hachage des mots de passe.
- **Profil** : Accès à un espace personnel.
- **Suivi de commande** : Historique complet des achats passés par l'utilisateur.

###  Boutique & Panier
- **Catalogue** : Affichage dynamique des produits depuis la base de données.
- **Fiche Produit** : Détails techniques, prix et état du stock.
- **Gestion du Panier** : Ajout, modification et suppression d'articles avant commande.
- **Validation de Commande** : Transformation du panier en commande avec mise à jour des stocks.

###  Administration (Compte Admin)
- **Gestion des Produits** : Seul l'administrateur peut **ajouter** ou **supprimer** des produits du catalogue.
- **Sécurisation** : Accès restreint aux routes sensibles via le contrôleur.


##  Installation
- ouvrir phpmyamin :http://localhost/phpmyadmin/
- creer la table : "ecommerce_mvc"
- telecharger la base de donee : "ecommerce_mvc.sql"
- lancer : "http://localhost/ecommerce_tp/index.php"

## Architecture 

ecommerce_tp/               
├── index.php
├── ecommerce_mvc.sql
├── README.md        
├── app/                    
│   ├── controllers/        
│   │   ├── CartController.php
│   │   ├── OrderController.php
│   │   ├── ProductController.php
│   │   └── UserController.php
│   └── models/             
│       ├── OrderModel.php
│       ├── ProductModel.php
│       └── UserModel.php
├── config/                 
│   └── Database.php        
├── public/                 
│   └── css/
│       └── style.css       
├── views/                  
│   ├── catalogue.php
│   ├── fiche_produit.php
│   ├── panier.php
│   ├── login.php
│   ├── register.php
│   ├── historique.php
│   ├── product_add_form.php
│   └── template.php        
             