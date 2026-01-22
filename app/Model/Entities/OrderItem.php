<?php

namespace App\Model\Entities;

use LeanMapper\Entity;

/**
 * Class OrderItem
 * @package App\Model\Entities
 * @property int $id
 * @property Order $order m:hasOne
 * @property Product $product m:hasOne
 * @property int $count
 * @property float $price
 */
class OrderItem extends Entity {
}