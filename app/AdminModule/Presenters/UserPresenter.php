<?php

namespace App\AdminModule\Presenters;

use App\AdminModule\Components\UserEditForm\UserEditForm;
use App\AdminModule\Components\UserEditForm\UserEditFormFactory;
use App\Model\Facades\UsersFacade;
use Nette\Utils\Paginator;

/**
 * Class UserPresenter
 * @package App\AdminModule\Presenters
 */
class UserPresenter extends BasePresenter {
    private UsersFacade $usersFacade;
    private UserEditFormFactory $userEditFormFactory;

    /**
     * Akce pro vykreslení seznamu uživatelů s paginací
     */
    public function renderDefault(int $page = 1): void {
        $usersCount = $this->usersFacade->getUsersCount(); // Předpokládaná metoda ve fasádě

        $paginator = new Paginator();
        $paginator->setItemCount($usersCount);
        $paginator->setItemsPerPage(8);
        $paginator->setPage($page);

        $this->template->users = $this->usersFacade->findUsers(
            $paginator->getLength(),
            $paginator->getOffset()
        );

        $this->template->paginator = $paginator;
    }
    public function renderEdit(int $id): void {
        try {
            $userEntity = $this->usersFacade->getUser($id);
        } catch (\Exception $e) {
            $this->flashMessage('Požadovaný uživatel nebyl nalezen.', 'error');
            $this->redirect('default');
        }

        // Naplnění formuláře daty z entity
        $form = $this->getComponent('userEditForm');
        $form->setDefaults($userEntity);

        $this->template->userEntity = $userEntity;
    }

    /**
     * Signál pro odstranění uživatele
     */
    public function handleDelete(int $id): void {
        // Kontrola, aby admin nesmazal sám sebe
        if ($id === $this->user->getId()) {
            $this->flashMessage('Nemůžete smazat vlastní uživatelský účet.', 'error');
            $this->redirect('default');
        }

        try {
            $this->usersFacade->deleteUser($id);
            $this->flashMessage('Uživatel byl úspěšně odstraněn.');
        } catch (\Exception $e) {
            $this->flashMessage('Uživatele nelze odstranit. Pokud má v systému historii (např. objednávky), raději jej zablokujte pomocí BANu.', 'error');
        }
        $this->redirect('default');
    }
    protected function createComponentUserEditForm(): UserEditForm {
        $form = $this->userEditFormFactory->create();

        $form->onCancel[] = function() {
            $this->redirect('default');
        };

        $form->onFinished[] = function($message = null) {
            if ($message) {
                $this->flashMessage($message, 'success');
            }
            $this->redirect('default');
        };

        $form->onFailed[] = function($message = null) {
            if ($message) {
                $this->flashMessage($message, 'error');
            }
        };

        return $form;
    }
    public function injectUsersFacade(UsersFacade $usersFacade): void {
        $this->usersFacade = $usersFacade;
    }

    public function injectUserEditFormFactory(UserEditFormFactory $userEditFormFactory): void {
        $this->userEditFormFactory = $userEditFormFactory;
    }
}