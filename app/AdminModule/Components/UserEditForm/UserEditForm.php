<?php

namespace App\AdminModule\Components\UserEditForm;

use App\Model\Entities\User;
use App\Model\Facades\UsersFacade;
use Nette;
use Nette\Application\UI\Form;
use Nette\Forms\Controls\SubmitButton;
use Nette\SmartObject;
use Nextras\FormsRendering\Renderers\Bs4FormRenderer;
use Nextras\FormsRendering\Renderers\FormLayout;

/**
 * Class UserEditForm
 * @package App\AdminModule\Components\UserEditForm
 * * @method onFinished(string $message = '')
 * @method onFailed(string $message = '')
 * @method onCancel()
 */
class UserEditForm extends Form
{
    use SmartObject;

    public array $onFinished = [];
    public array $onFailed = [];
    public array $onCancel = [];

    private UsersFacade $usersFacade;

    public function __construct(UsersFacade $usersFacade, Nette\ComponentModel\IContainer $parent = null, string $name = null)
    {
        parent::__construct($parent, $name);
        $this->setRenderer(new Bs4FormRenderer(FormLayout::VERTICAL));
        $this->usersFacade = $usersFacade;
        $this->createSubcomponents();
    }

    private function createSubcomponents(): void
    {
        $userId = $this->addHidden('id');

        // Jméno necháme editovatelné (pro opravy administrativou)
        $this->addText('name', 'Jméno a příjmení')
            ->setRequired('Zadejte jméno uživatele.')
            ->setMaxLength(100);

        // E-mail uzamkneme - admin ho vidí, ale nemůže ho jen tak přepsat
        $this->addEmail('email', 'E-mail (Login)')
            ->setHtmlAttribute('readonly', true) // Uživatel se aspoň nesplete
            ->setOption('description', 'Login (e-mail) nelze z bezpečnostních důvodů měnit.');


        $roles = ['authenticated' => 'Registrovaný zákazník', 'admin' => 'Administrátor'];
        $this->addSelect('role', 'Oprávnění / Role', $roles)
            ->setRequired();

        $this->addCheckbox('active', 'Účet je aktivní (povolen přihlášení)');

        $this->addSubmit('ok', 'Uložit změny')
            ->onClick[] = function (SubmitButton $button) {
            $values = $this->getValues('array');
            $user = $this->usersFacade->getUser((int)$values['id']);

            $user->name = $values['name'];
            $user->active = $values['active'];
            $user->role = $this->usersFacade->getRole($values['role']);

            $this->usersFacade->saveUser($user);
            $this->onFinished('Uživatel byl upraven. Login zůstal zachován.');
        };
    }

    /**
     * @param User|array|object $values
     */
    public function setDefaults($values, bool $erase = false): self
    {
        if ($values instanceof User) {
            $values = [
                'id' => $values->userId,
                'name' => $values->name,
                'email' => $values->email,
                'role' => ($values->role ? $values->role->roleId : null),
                'active' => $values->active,
                'facebookId' => $values->facebookId
            ];
        }
        parent::setDefaults($values, $erase);
        return $this;
    }
}