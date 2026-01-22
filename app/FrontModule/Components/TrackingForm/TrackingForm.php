<?php

namespace App\FrontModule\Components\TrackingForm;

use App\Model\Facades\OrdersFacade;
use Nette\Application\UI\Form;
use Nette\SmartObject;
use Nextras\FormsRendering\Renderers\Bs4FormRenderer;
use Nextras\FormsRendering\Renderers\FormLayout;

/**
 * Nyní dědíme přímo od Form, stejně jako OrderForm
 */
final class TrackingForm extends Form
{
    use SmartObject;

    /** @var callable[] function(Order $order) */
    public array $onOrderFound = [];

    public function __construct(
        private OrdersFacade $ordersFacade
    ) {
        parent::__construct();
        $this->setRenderer(new Bs4FormRenderer(FormLayout::VERTICAL));

        $this->createSubcomponents();
    }

    private function createSubcomponents(): void
    {
        $this->addText('number', 'Číslo objednávky:')
            ->setRequired('Zadejte prosím číslo objednávky.')
            ->setHtmlAttribute('placeholder', 'Např. 2026001')
            ->addRule(Form::PATTERN, 'Číslo objednávky obsahuje pouze číslice.', '^\d+$');

        $this->addEmail('email', 'E-mail:')
            ->setRequired('Zadejte e-mail použitý v objednávce.')
            ->setHtmlAttribute('placeholder', 'vas@email.cz');

        $this->addSubmit('submit', 'Vyhledat objednávku')
            ->setHtmlAttribute('class', 'btn btn-primary mt-3');

        $this->onSuccess[] = [$this, 'processForm'];
    }

    public function processForm(Form $form, \stdClass $values): void
    {
        $order = $this->ordersFacade->findOrderByPublicData($values->number, $values->email);

        if ($order) {
            $this->onOrderFound($order);
        } else {
            $this->addError('Objednávka se zadaným číslem a e-mailem nebyla nalezena.');
        }
    }
    public function setOrderNumber(string $number): void
    {
        $this['number']->setDefaultValue($number);
    }
}