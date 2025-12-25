<?php

namespace App\Model;

// Cette classe va contenir les données de notre formulaire
class CartItem
{
    public ?int $quantity = 1; // Quantité par défaut
    public ?string $color = 'black'; // Couleur par défaut
}
