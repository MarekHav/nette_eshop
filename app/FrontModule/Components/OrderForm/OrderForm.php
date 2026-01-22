<?php

namespace App\FrontModule\Components\OrderForm;

use Nette;
use Nette\Application\UI\Form;
use Nette\Forms\Controls\SubmitButton;
use Nette\SmartObject;
use Nextras\FormsRendering\Renderers\Bs4FormRenderer;
use Nextras\FormsRendering\Renderers\FormLayout;

/**
 * @method onFinished(array $values)
 * @method onCancel()
 */
final class OrderForm extends Form
{
    use SmartObject;

    /** @var callable[] */
    public array $onFinished = [];

    /** @var callable[] */
    public array $onCancel = [];

    public function __construct(
        private bool $requireEmail,
        ?Nette\ComponentModel\IContainer $parent = null,
        ?string $name = null,
    ) {
        parent::__construct($parent, $name);

        $this->setRenderer(new Bs4FormRenderer(FormLayout::VERTICAL));
        $this->createSubcomponents();
    }

    private function createSubcomponents(): void
    {
        $this->addGroup('Doručovací údaje');

        $emailInput = $this->addEmail('email', 'E-mail:')
            ->setRequired('Zadejte prosím e-mail.')
            ->addRule(Form::EMAIL, 'Zadejte platný e-mail.')
            ->addRule(Form::MAX_LENGTH, 'E-mail je příliš dlouhý.', 255);

        if (!$this->requireEmail) {
            // Nastavíme HTML atribut readonly
            $emailInput->setHtmlAttribute('readonly', 'readonly');
        }
        $this->addText('name', 'Jméno a příjmení:')
            ->setRequired('Zadejte prosím jméno a příjmení.')
            ->setHtmlAttribute('placeholder', 'Jan Novák')
            ->addRule(Form::MAX_LENGTH, 'Jméno je příliš dlouhé.', 100);

        $this->addText('street', 'Ulice a číslo popisné:')
            ->setRequired('Zadejte prosím ulici a číslo popisné.')
            ->setHtmlAttribute('placeholder', 'Např. Masarykova 123/5')
            ->addRule(Form::PATTERN, 'Adresa obsahuje nepovolené znaky (< nebo >).', '^[^<>]*$')
            ->addRule(Form::MAX_LENGTH, 'Ulice je příliš dlouhá (max 255 znaků).', 255);

        $this->addText('city', 'Město:')
            ->setRequired('Zadejte prosím město.')
            ->addRule(Form::MAX_LENGTH, 'Město je příliš dlouhé (max 255 znaků).', 255)
            ->addRule(Form::PATTERN, 'Město obsahuje nepovolené znaky (< nebo >).', '^[^<>]*$');

        $this->addText('zip', 'PSČ:')
            ->setRequired('Zadejte prosím PSČ.')
            ->setHtmlAttribute('placeholder', '123 45')
            ->addRule(Form::PATTERN, 'PSČ musí obsahovat 5 číslic.', '^\d{3} ?\d{2}$');

        $this->addGroup('Doprava a Platba');

        $this->addRadioList('delivery', 'Způsob dopravy:', [
            'ceska posta' => 'Česká pošta',
            'ppl' => 'PPL',
            'osobni odber' => 'Osobní odběr',
        ])
            ->setRequired('Vyberte způsob dopravy.')
            ->setDefaultValue('osobni odber');

        $this->addRadioList('payment', 'Způsob platby:', [
            'bankovni prevod' => 'Bankovní převod',
            'platba kartou' => 'Platba kartou',
            'dobirka' => 'Dobírka',
        ])
            ->setRequired('Vyberte způsob platby.')
            ->setDefaultValue('platba kartou');

        $this->addSubmit('send', 'Odeslat objednávku s povinností platby')
            ->onClick[] = function (SubmitButton $button): void {
            $values = $this->getValues('array');
            $this->onFinished($values);
        };

        $this->addSubmit('storno', 'Zrušit')
            ->setValidationScope([])
            ->onClick[] = function (): void {
            $this->onCancel();
        };
    }
}
