<?php

namespace App\FrontModule\Components\CarouselControl;

/**
 * Interface CarouselControlFactory
 * @package App\FrontModule\Components\CarouselControl
 */
interface CarouselControlFactory{

  public function create():CarouselControl;

}