<?php

namespace App\AdminModule\Components\OrderEditForm;

interface OrderEditFormFactory
{
    public function create():OrderEditForm;
}