<?php

namespace App\FrontModule\Components\TrackingForm;

interface TrackingFormFactory
{
    public function create(): TrackingForm;
}