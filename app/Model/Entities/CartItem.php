<?php


namespace App\Model\Entities;


use LeanMapper\Entity;

/**
 * Class CartItem
 * @package App\Model\Entities
 * @property int $cartItemId
 * @property Product $product m:hasOne
 * @property Cart $cart m:hasOne
 * @property int $count = 0
 */
class CartItem extends Entity{
    public function canIncrement(): bool
    {
        return $this->count < $this->product->stockQuantity;
    }
    public function canDecrement(): bool
    {
        return $this->count > 1;
    }

}