<?php

namespace App\AdminModule\Components\ProductFilterForm;

/**
 * Interface ProductFilterFormFactory
 * @package App\AdminModule\Components\ProductFilterForm
 */
interface ProductFilterFormFactory{

    public function create(): ProductFilterForm;

}