<?php

namespace App\Model\Entities;

use LeanMapper\Entity;
use DateTime;

/**
 * Class Order
 * @package App\Model\Entities
 * * @property int $orderId m:column(order_id)
 * @property string $number
 * @property-read User|null $user m:hasOne
 * @property int|null $userId
 * @property string|null $name
 * @property string|null $email m:column(email)
 * @property string $street
 * @property string $city
 * @property string $zip
 * @property string $payment
 * @property string $delivery
 * @property string $status
 * @property float $totalPrice
 * @property \DateTimeInterface $createdAt
 * @property DateTime|null $modifiedAt
 * // @property OrderItem[] $items m:belongsToMany
 */

class Order extends Entity implements \Nette\Security\Resource
{


    function getResourceId():string{
        return 'Order';
    }
    public function getFormattedAddress(): string
    {
        return $this->street . ', ' . $this->zip . ' ' . $this->city;
    }
}