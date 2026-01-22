<?php

namespace App\AdminModule\Presenters;

use App\Model\Facades\OrdersFacade;
use App\AdminModule\Components\OrderEditForm\OrderEditForm; // Nezapomeňte tento import!
use Nette\Application\UI\Form;
use Nette\Utils\Paginator;

class OrderPresenter extends BasePresenter {
    /** * @var string|null
     * @persistent
     */
    public $status = null;

    private OrdersFacade $orderFacade;

    public function __construct(OrdersFacade $orderFacade) {
        parent::__construct();
        $this->orderFacade = $orderFacade;
    }

    public function renderDefault(int $page = 1): void {
        $paginator = new Paginator;
        $paginator->setItemCount($this->orderFacade->getOrdersCount($this->status));
        $paginator->setItemsPerPage(8);
        $paginator->setPage($page);

        $this->template->orders = $this->orderFacade->findOrders(
            $paginator->getLength(),
            $paginator->getOffset(),
            $this->status
        );

        $this->template->paginator = $paginator;

        $this->template->currentStatus = $this->status;
    }

    public function handleResetFilter(): void {
        $this->status = null;
        $this->redirect('this');
    }

    public function renderDetail(int $id): void {
        $order = $this->orderFacade->getOrderById($id);
        if (!$order) {
            $this->flashMessage('Objednávka nenalezena.', 'error');
            $this->redirect('default');
        }
        $this->template->order = $order;

        $this['orderEditForm']->setDefaults([
            'id' => $order->orderId,
            'status' => $order->status,
            'email' => $order->email,
            'street' => $order->street,
            'city' => $order->city,
            'zip' => $order->zip
        ]);
    }

    /**
     * Signál pro rychlou změnu stavu z detailu/přehledu
     */
    public function handleStatus(int $id, string $status): void {
        try {
            $this->orderFacade->updateOrderStatus($id, $status);
            $this->flashMessage("Stav objednávky byl změněn na: $status", 'success');
        } catch (\Exception $e) {
            $this->flashMessage('Chyba při změně stavu.', 'danger');
        }
        $this->redirect('this');
    }

    /**
     * Akce pro načtení dat do formuláře při editaci
     */
    public function actionEdit(int $id): void {
        $order = $this->orderFacade->getOrderById($id);
        if (!$order) {
            $this->flashMessage('Objednávka nenalezena.');
            $this->redirect('default');
        }
        // Nastavíme výchozí hodnoty do formuláře
        $this['orderEditForm']->setDefaults($order);
        $this->template->order = $order;
    }

    /**
     * Továrnička na editační formulář
     */
    protected function createComponentOrderEditForm(): OrderEditForm {
        // Vytvoříme instanci formuláře a předáme fasádu
        $form = new OrderEditForm($this->orderFacade);

        $form->onFinished[] = function ($message) {
            $this->flashMessage($message, 'success');
            $this->redirect('default');
        };

        $form->onFailed[] = function ($message) {
            $this->flashMessage($message, 'danger');
        };

        $form->onCancel[] = function () {
            $this->redirect('default');
        };

        return $form;
    }
    #endregion
}