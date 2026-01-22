<?php

namespace App\FrontModule\Presenters;

use App\FrontModule\Components\OrderForm\OrderForm;
use App\FrontModule\Components\OrderForm\OrderFormFactory;
use App\FrontModule\Components\TrackingForm\TrackingForm;
use App\FrontModule\Components\TrackingForm\TrackingFormFactory;
use App\Model\Entities\Cart;
use App\Model\Entities\CartItem;
use App\Model\Facades\CartFacade;
use App\Model\Facades\OrdersFacade;
use App\Model\Facades\UsersFacade;
use App\Model\Facades\ProductsFacade;
use Nette\Http\Session;
use Nette\Http\SessionSection;
use Nette\Application\UI\Form;


class OrderPresenter extends BasePresenter
{
    /** @var string|null @persistent */
    public $number = null;
    private SessionSection $cartSession;

    public function __construct(
        private OrdersFacade $orderFacade,
        private CartFacade $cartFacade,
        private OrderFormFactory $orderFormFactory,
        private TrackingFormFactory $trackingFormFactory,
        private UsersFacade $usersFacade,
        private ProductsFacade $productFacade,
        Session $session,
    ) {
        parent::__construct();
        $this->cartSession = $session->getSection('cart');
    }

    /**
     * Pomocná metoda pro získání aktuálního košíku
     * Řeší přihlášené i nepřihlášené uživatele
     */
    private function getCart(): ?Cart
    {
        try {
            if ($this->user->isLoggedIn()) {
                // 1) přihlášený uživatel -> košík dle userId
                return $this->cartFacade->getCartByUser($this->user->id);
            }

            // 2) host -> košík dle cartId v session
            $cartId = $this->cartSession->get('cartId');
            if ($cartId) {
                return $this->cartFacade->getCartById((int) $cartId);
            }
        } catch (\Throwable $e) {
            return null;
        }

        return null;
    }

    public function renderDefault(): void
    {
        $cart = $this->getCart();

        // Pokud košík neexistuje nebo je prázdný (nemá položky), nepustíme dál
        if (!$cart || empty($cart->items)) {
            $this->flashMessage('Váš košík je prázdný.', 'info');
            $this->redirect('Homepage:');
        }

        $this->template->cart = $cart;
    }

    public function renderFinished(int $id): void
    {
        try {
            $order = $this->orderFacade->getOrderById($id);
            $this->template->order = $order;
            // překlad statusu pro UI
            $this->template->orderStatusText = $this->translateOrderStatus($order->status);
        } catch (\Throwable $e) {
            $this->flashMessage('Objednávka nebyla nalezena.', 'error');
            $this->redirect('Homepage:');
        }
    }


    public function renderOverview():void{
    //ověření že je uživatel přihlášen
    if($this->user->isLoggedIn()){
        //získání uživatelského ID
        $userId = $this->user->getId();
        
        //paginator
        $paginator = new \Nette\Utils\Paginator();
        $paginator->setItemCount($this->orderFacade->getOrdersCountForUser($userId));
        $paginator->setItemsPerPage(10);
        $paginator->setPage($this->getParameter('page', 1));


        //získání objednávek uživatele 
        $orders = $this->orderFacade->findOrdersForUser($userId, $paginator->getLength(), $paginator->getOffset());

        $orderStatusText = [];
        foreach ($orders as $order) {
            $orderStatusText[$order->orderId] = $this->translateOrderStatus($order->status);
        }

        //předání objednávek do šablony
        $this->template->orders = $orders;

        $this->template->orderStatusText = $orderStatusText;

        //předání paginatoru
        $this->template->paginator = $paginator;

    }else{
        $this->flashMessage('Pro zobrazení přehledu objednávek se musíte přihlásit.','info');
        $this->redirect('User:login');
    }
    }

    public function renderDetail(int $id):void{

        //kontrola že je uživatel přihlášen 
        if($this->user->isLoggedIn()){
            //kontrola že objednávka patří přihlášenému uživateli
        

                try{
                    $order = $this->orderFacade->findOrderById($id);
                }catch(\Throwable $e){
                    $this->flashMessage('Objednávka nebyla nalezena.','error');
                    $this->redirect('Order:overview');
                    

                };
                
                if($order->userId === $this->user->getId()){

                //ověření, že objednávka může být zrušena

                // překlad statusu pro UI
                $this->template->orderStatusText = $this->translateOrderStatus($order->status);
                $ableToCancel = false;
                if($order->status === 'new'){
                    $ableToCancel = true;
                }
                $this->template->ableToCancel = $ableToCancel;

                //předání objednávky do šablony
                $this->template->order = $order;
                
                //předání ID objednávky do formuláře pro zrušení objednávky
                $this['cancelOrderForm']->setDefaults(['orderId' => $order->orderId]);
                //předání položek objednávky do šablony
                $orderItem = $this->orderFacade->getOrderItemsByOrderId($id);
                $this->template->orderItems = $orderItem;

                }else{
                    $this->flashMessage('Nemáte oprávnění zobrazit tuto objednávku.','error');
                    $this->redirect('Order:overview');
                }

                

            
        }else{
            $this->flashMessage('Pro zobrazení detailu objednávky se musíte přihlásit.','info');
            $this->redirect('User:login');
        }

    }


    //metoda pro přeložení stavu do češtiny
    private function translateOrderStatus(string $status):string{
        return match ($status) {
        'new' => 'Nová',
        'paid' => 'Zaplaceno',
        'shipped' => 'Odesláno',
        'ready' => 'Připraveno k vyzvednutí',
        'completed' => 'Dokončeno',
        'cancelled' => 'Zrušeno',
        'waiting' => 'Čeká na platbu',
        default => $status,
    };

    }

    //metoda pro znovu objednání položek z již proběhlé objednávky
    public function handleReorder(int $id): void {

        //získání/vytvoření košíku
        $cart = $this->getCart();
        if(!$cart){
            $cart = new Cart();
            $cart->userId = $this->user->id;
            $this->cartFacade->saveCart($cart);
            //uložení ID košíku do session
            $this->cartSession->set('cartId', $cart->cartId);
        }

        $cart->updateCartItems();

        //získání položek z detailu objednávky
        $orderItems = $this->orderFacade->getOrderItemsByOrderId($id);
        //přidání položek do košíku
        $addedAny = false;
        $warnings = [];
        foreach($orderItems as $item){
            //získání produktu
            $product = $item->product;
            //získání chtěného množství
            $desiredQuantity = $item->count;

            $existingCartItem = null;
            foreach ($cart->items as $cartItem) {
                if ($cartItem->product->productId === $product->productId) {
                    $existingCartItem = $cartItem;
                    break;
                }
            }

            $currentQuantity = $existingCartItem ? $existingCartItem->count : 0;
            $availableToAdd = max(0, $product->stockQuantity - $currentQuantity);
            $addCount = min($desiredQuantity, $availableToAdd);

            if ($addCount <= 0) {
                $warnings[] = 'Produkt "' . $product->title . '" nebyl pridan, protoze neni skladem.';
                continue;
            }

            if ($existingCartItem) {
                $existingCartItem->count += $addCount;
                $this->cartFacade->saveCartItem($existingCartItem);
            } else {
                $newItem = new CartItem();
                $newItem->cart = $cart;
                $newItem->product = $product;
                $newItem->count = $addCount;
                $this->cartFacade->saveCartItem($newItem);
            }

            $addedAny = true;

            if ($addCount < $desiredQuantity) {
                $warnings[] = 'Produkt "' . $product->title . '" byl pridan jen v poctu ' . $addCount . ' ks (není skladem dostatečné množství).';
            }
        }

        $this->cartFacade->saveCart($cart);

        foreach ($warnings as $message) {
            $this->flashMessage($message, 'warning');
        }

        if ($addedAny) {
            $this->flashMessage('Polozky z objednavky byly pridany do kosiku.','success');
        } else {
            $this->flashMessage('Do kosiku se nepodarilo pridat zadne polozky.','warning');
        }

        $this->redirect('Cart:default');
    }


    protected function createComponentCancelOrderForm(): Form{
        $form = new Form();
        $form->addProtection();
        $form->addHidden('orderId');

        $form->addSubmit('cancel', 'Zrusit objednavku')
            ->setHtmlAttribute('class', 'btn btn-danger');

        $form->onSuccess[] = function (Form $form, \stdClass $values): void {
            $id = (int) $values->orderId;

            try {
                $order = $this->orderFacade->findOrderById($id);
            } catch (\Throwable $e) {
                $this->flashMessage('Objednavka nebyla nalezena.', 'error');
                $this->redirect('Order:detail', $id);
                return;
            }

            if (!$this->user->isLoggedIn()) {
                $this->flashMessage('Pro zruseni objednavky se musite prihlasit.', 'info');
                $this->redirect('User:login');
                return;
            }

            if ($order->userId === $this->user->getId() && $order->status === 'new') {
                $this->orderFacade->cancelOrder($id);
                $this->flashMessage('Objednavka byla zrusena.', 'success');
            } else {
                $this->flashMessage('Objednavku nelze zrusit.', 'error');
            }

            $this->redirect('Order:detail', $id);
            
        };

        return $form;
    }




    protected function createComponentOrderForm(): OrderForm
    {
        $isLoggedIn = $this->getUser()->isLoggedIn();

        $form = $this->orderFormFactory->create(!$isLoggedIn);

        if ($isLoggedIn) {
            try {
                $userId = $this->getUser()->getId();
                $userEntity = $this->usersFacade->getUser($userId);

                $defaults = [
                    'name'   => $userEntity->name,
                    'email'  => $userEntity->email,
                    'street' => $userEntity->street,
                    'city'   => $userEntity->city,
                    'zip'    => $userEntity->zip,
                ];

                $defaults = array_filter($defaults, function($value) {
                    return $value !== null && $value !== '';
                });

                $form->setDefaults($defaults);
            } catch (\Exception $e) {
                // nothing happens here
            }
        }

        // po úspěšném odeslání formuláře vytvoříme objednávku
        $form->onFinished[] = function (array $values): void {
            $this->processOrder($values);
        };

        // volitelně: cancel tlačítko (pokud ho ve formuláři máte)
        $form->onCancel[] = function (): void {
            $this->redirect('Homepage:');
        };

        return $form;
    }

    private function processOrder(array $values): void
    {
        try {
            $cart = $this->getCart();
            if (!$cart) {
                $this->error('Košík nebyl nalezen.');
            }
            if ($this->user->isLoggedIn()) {
                $values['email'] = $this->user->identity->email;
            }
            // vytvoření objednávky z košíku
            $order = $this->orderFacade->createOrderFromCart($cart, $values);

            // smazání košíku + session
            $this->cartFacade->deleteCart($cart);
            $this->cartSession->remove('cartId');

            $this->flashMessage('Objednávka č. ' . $order->number . ' byla úspěšně přijata!', 'success');
            $this->redirect('finished', ['id' => $order->orderId]);

        } catch (\Nette\Application\AbortException $e) {
            throw $e;
        } catch (\Throwable $e) {
            $this->flashMessage('Nepodařilo se vytvořit objednávku: ' . $e->getMessage(), 'danger');
        }
    }
    protected function createComponentTrackingForm(): TrackingForm
    {
        $form = $this->trackingFormFactory->create();

        if ($this->number) {
            $form->setOrderNumber($this->number);
        }
        if ($this->getUser()->isLoggedIn()) {
            try {
                $userId = $this->getUser()->getId();
                $userEntity = $this->usersFacade->getUser($userId);
                $form->setDefaults([
                    'email' => $userEntity->email
                ]);
            } catch (\Exception $e) {
            }
        }
        $form->onOrderFound[] = function ($order) {
            $this->setupTrackingView($order);
        };

        return $form;
    }
    private function calculateStep(string $status): int
    {
        return match ($status) {
            'new', 'waiting' => 1,
            'paid' => 2,              // Zaplaceno
            'ready', 'shipped' => 3,  // Expedice
            'completed' => 4,         // Hotovo
            'cancelled' => 0,         // Storno
            default => 1,
        };
    }
    private function setupTrackingView(\App\Model\Entities\Order $order): void
    {
        $this->template->trackingOrder = $order;
        $this->template->trackingStatusText = $this->translateOrderStatus($order->status);
        $this->template->trackingStep = $this->calculateStep($order->status);

        $this->template->trackingItems = $this->orderFacade->getOrderItemsByOrderId($order->orderId);

        $this->template->ableToCancel = ($order->status === 'new');
    }
}
