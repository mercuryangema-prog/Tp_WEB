<?php
// /app/models/ProductModel.php

class ProductModel {
    /**
     * Simule la récupération des produits depuis une base de données.
     * @return array La liste des produits.
     */
    public function getAllProducts() {
        // En production, ceci serait une requête SQL (ex: SELECT * FROM products)
        return [
            [
                'id' => 1, 
                'name' => 'Smartphone K-Tech X', 
                'price' => 799.99, 
                'description' => 'Le dernier cri de la technologie mobile.'
            ],
            [
                'id' => 2, 
                'name' => 'Écouteurs sans fil Ultra', 
                'price' => 149.50, 
                'description' => 'Qualité audio exceptionnelle et réduction de bruit.'
            ],
            [
                'id' => 3, 
                'name' => 'Montre Connectée Sport', 
                'price' => 299.00, 
                'description' => 'Suivi GPS et cardiaque avancé.'
            ]
        ];
    }
}