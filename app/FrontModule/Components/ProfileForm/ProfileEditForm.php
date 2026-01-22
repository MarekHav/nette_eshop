<?php

namespace App\FrontModule\Components\ProfileEditForm;

use App\Model\Entities\User;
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
final class ProfileEditForm extends Form
{
    use SmartObject;

    /** @var callable[] */
    public array $onFinished = [];

    /** @var callable[] */
    public array $onCancel = [];

    public function __construct(
        private User $user,
        ?Nette\ComponentModel\IContainer $parent = null,
        ?string $name = null,
    ) {
        parent::__construct($parent, $name);

        $this->setRenderer(new Bs4FormRenderer(FormLayout::VERTICAL));
        $this->createSubcomponents();
        $this->setDefaultsFromUser();
    }

    private function createSubcomponents(): void
    {
        $this->addGroup('Osobní údaje');

        $this->addText('name', 'Jméno a příjmení:')
            ->setRequired('Zadejte prosím své jméno a přijmení.')
            ->addRule(Form::MAX_LENGTH, 'Jméno je příliš dlouhé (max 100 znaků).', 100);

        $this->addEmail('email', 'E-mail:')
            ->setDisabled(true)
            ->setHtmlAttribute('title', 'E-mail nelze změnit');

        $this->addGroup('Adresa');

        $this->addText('street', 'Ulice a číslo popisné:')
            ->setNullable()
            ->setHtmlAttribute('placeholder', 'Např. Masarykova 123/5')
            ->addRule(Form::PATTERN, 'Adresa obsahuje nepovolené znaky (< nebo >).', '^[^<>]*$')
            ->addRule(Form::MAX_LENGTH, 'Ulice je příliš dlouhá (max 255 znaků).', 255);

        $this->addText('city', 'Město:')
            ->setNullable()
            ->addRule(Form::MAX_LENGTH, 'Město je příliš dlouhé (max 255 znaků).', 255)
            ->addRule(Form::PATTERN, 'Město obsahuje nepovolené znaky (< nebo >).', '^[^<>]*$');

        $this->addText('zip', 'PSČ:')
            ->setNullable()
            ->setHtmlAttribute('placeholder', '123 45')
            ->addRule(Form::PATTERN, 'PSČ musí obsahovat 5 číslic.', '^\d{3} ?\d{2}$');

        $this->addGroup('');

        $this->addSubmit('ok', 'Uložit změny')
            ->onClick[] = function (SubmitButton $button): void {
            $values = $this->getValues('array');
            $this->onFinished($values);
        };

        $this->addSubmit('storno', 'Zrušit')
            ->setValidationScope([])
            ->setHtmlAttribute('class', 'btn btn-secondary')
            ->onClick[] = function (): void {
            $this->onCancel();
        };
    }

    private function setDefaultsFromUser(): void
    {
        $this->setDefaults([
            'name' => $this->user->name,
            'email' => $this->user->email,
            'street' => $this->user->street,
            'city' => $this->user->city,
            'zip' => $this->user->zip,
        ]);
    }
}