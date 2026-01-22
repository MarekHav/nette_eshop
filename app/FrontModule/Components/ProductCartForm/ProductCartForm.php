<?php

namespace App\FrontModule\Components\ProductCartForm;

use App\FrontModule\Components\CartControl\CartControl;
use Nette;
use Nette\Application\UI\Form;
use Nette\Forms\Controls\SubmitButton;
use Nette\Forms\Controls\TextInput;
use Nette\SmartObject;
use Nextras\FormsRendering\Renderers\Bs4FormRenderer;
use Nextras\FormsRendering\Renderers\FormLayout;

class ProductCartForm extends Form
{
    use SmartObject;

    private CartControl $cartControl;
    private int $stockQuantity = 0;

    private ?TextInput $countInput = null;
    private ?SubmitButton $okButton = null;

    public function __construct(Nette\ComponentModel\IContainer $parent = null, string $name = null)
    {
        parent::__construct($parent, $name);

        $this->setRenderer(new Bs4FormRenderer(FormLayout::VERTICAL));
        $this->createSubcomponents();

        $this->onValidate[] = function (): void {
            if (!$this->countInput) {
                return;
            }

            $count = (int) ($this->countInput->getValue() ?? 0);

            if ($this->stockQuantity <= 0) {
                $this->countInput->addError('Produkt není skladem.');
                return;
            }

            if ($count < 1) {
                $this->countInput->addError('Chybný počet kusů.');
                return;
            }

            $max = min($this->stockQuantity, 100);
            if ($count > $max) {
                $this->countInput->addError("Maximálně lze objednat {$max} ks.");
            }
        };

        // defaultně disable (dokud presenter nenastaví stock)
        $this->applyStockConstraints();
    }

    public function setCartControl(CartControl $cartControl): void
    {
        $this->cartControl = $cartControl;
    }

    public function setStockQuantity(int $stockQuantity): void
    {
        $this->stockQuantity = max(0, (int) $stockQuantity);
        $this->applyStockConstraints();
    }

    private function createSubcomponents(): void
    {
        $this->addHidden('productId');

        $this->countInput = $this->addInteger('count', 'Počet kusů');
        $this->countInput->setDefaultValue(1);

        $this->countInput->addRule(Form::RANGE, 'Chybný počet kusů.', [1, 100]);

        $this->countInput->setHtmlAttribute('min', 1);
        $this->countInput->setHtmlAttribute('step', 1);
        $this->countInput->setHtmlAttribute('max', 10);

        $this->okButton = $this->addSubmit('ok', 'přidat do košíku');
    }

    private function applyStockConstraints(): void
    {
        if (!$this->countInput || !$this->okButton) {
            return;
        }
        $this->countInput->setDefaultValue(1);

        if ($this->stockQuantity <= 0) {
            $this->countInput->setDisabled(true);
            $this->okButton->setDisabled(true);
            $this->okButton->setCaption('Vyprodáno');
            $this->okButton->setHtmlAttribute('class', 'btn btn-danger');
            $this->countInput->setHtmlAttribute('max', 10);
            return;
        }
        $this->countInput->setDisabled(false);
        $this->okButton->setDisabled(false);
        $max = min($this->stockQuantity, 10);
        $this->countInput->setHtmlAttribute('max', $max);
        $this->okButton->setHtmlAttribute('class', 'btn btn-primary');
        $this->okButton->setCaption('Přidat do košíku');

    }
}
