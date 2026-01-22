<?php

namespace App\FrontModule\Components\ProfileEditForm;

use App\Model\Entities\User;

/**
 * Interface ProfileEditFormFactory
 * @package App\FrontModule\Components\ProfileEditForm
 */
interface ProfileEditFormFactory
{
    public function create(User $user): ProfileEditForm;
}