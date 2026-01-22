<?php

namespace App\FrontModule\Components\OrderForm;

use Nette\Application\UI\Form;

interface OrderFormFactory
{
    public function create(bool $requireEmail): OrderForm;
}
