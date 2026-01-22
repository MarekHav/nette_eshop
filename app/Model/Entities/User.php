<?php

namespace App\Model\Entities;

use LeanMapper\Entity;

/**
 * Class User
 * @package App\Model\Entities
 * @property int $userId
 * @property string $name
 * @property Role|null $role m:hasOne(role_id)
 * @property string $email
 * @property string|null $facebookId = null
 * @property string|null $password = null
 * @property bool $active = true
 * @property string|null $street
 * @property string|null $city
 * @property string|null $zip
 */
class User extends Entity{

}