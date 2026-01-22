<?php

namespace App\Model\Facades;

use App\Model\Entities\Cart;
use App\Model\Entities\Order;
use App\Model\Entities\OrderItem;
use App\Model\Entities\User;
use App\Model\Repositories\OrderItemRepository;
use App\Model\Repositories\OrderRepository;
use App\Model\Repositories\ProductRepository;
use Dibi\DateTime;
use LeanMapper\Connection;
use Nette\Application\LinkGenerator;
use Nette\Mail\Mailer;
use Nette\Mail\Message;
use Nette\Bridges\ApplicationLatte\TemplateFactory;

class OrdersFacade {

    private OrderRepository $orderRepository;
    private OrderItemRepository $orderItemRepository;
    private ProductRepository $productRepository;

    private Connection $connection;
    private string $mailFromEmail;
    private string $mailFromName;
    private Mailer $mailer;
    private TemplateFactory $templateFactory;

    public function __construct(OrderRepository $orderRepository, OrderItemRepository $orderItemRepository,
                                ProductRepository $productRepository, Connection $connection,
                                string $mailFromEmail,
                                string $mailFromName,
                                Mailer $mailer,
                                TemplateFactory $templateFactory,
                                LinkGenerator $linkGenerator) {
        $this->orderRepository = $orderRepository;
        $this->orderItemRepository = $orderItemRepository;
        $this->productRepository = $productRepository;
        $this->connection = $connection;
        $this->mailFromEmail = $mailFromEmail;
        $this->mailFromName = $mailFromName;
        $this->mailer = $mailer;
        $this->templateFactory = $templateFactory;
        $this->linkGenerator = $linkGenerator;
    }

    /**
     * Vytvoří novou objednávku z košíku a dat z formuláře
     * @param Cart $cart
     * @param array $customerData (jméno, adresa, doprava, platba...)
     * @return Order
     * @throws \Exception
     */
    public function createOrderFromCart(Cart $cart, array $customerData): Order {

        if (empty($cart->items)) {
            throw new \Exception('Košík je prázdný.');
        }
        foreach ($cart->items as $item) {
            $productId = (int)$item->product->productId;
            $product = $this->productRepository->find($productId);
            $available = (int)($product->stockQuantity ?? 0);
            $wanted = (int)($item->count ?? 0);
            if ($available <= 0) {
                throw new \Exception("Produkt \"{$product->title}\" není skladem.");
            }
            if ($wanted < 1) {
                throw new \Exception("Neplatný počet kusů u produktu \"{$product->title}\".");
            }
            if ($wanted > $available) {
                throw new \Exception(
                    "Produkt \"{$product->title}\": skladem je jen {$available} ks, v košíku máte {$wanted} ks."
                );
            }
        }
        if (isset($customerData['zip'])) {
            $customerData['zip'] = str_replace(' ', '', $customerData['zip']);
        }

        $this->connection->begin();
        try {
            $order = new Order();
            $order->assign($customerData);

            $order->userId = $cart->userId;
            $order->status = 'new';
            $order->createdAt = new \DateTime();
            $order->totalPrice = 0.0;

            foreach ($cart->items as $item) {
                $order->totalPrice += $item->product->price * $item->count;
            }
            $order->number = date('Ymd') . mt_rand(1000, 9999);
            while ($this->orderRepository->findCountBy(['number' => $order->number]) > 0) {
                $order->number = date('Ymd') . mt_rand(1000, 9999);
            }

            $this->orderRepository->persist($order);

            foreach ($cart->items as $cartItem) {
                $orderItem = new OrderItem();
                $orderItem->order = $order;
                $orderItem->product = $cartItem->product;
                $orderItem->count = $cartItem->count;
                $orderItem->price = $cartItem->product->price;

                $this->orderItemRepository->persist($orderItem);
            }

            foreach ($cart->items as $item) {
                $product = $this->productRepository->find($item->product->productId);
                $product->stockQuantity = (int)$product->stockQuantity - $item->count;
                $this->productRepository->persist($product);
            }
            $this->connection->commit();
            try {
                if (!empty($customerData['email'])) {
                    $this->sendConfirmationEmail($order);
                }
            } catch (\Exception $e) {

                // email fail, ale objednávka je v databázi
                bdump($e, 'Chyba mailingu');
            }
        } catch (\Exception $e) {
            $this->connection->rollback();
            throw $e;
        }
        return $order;
    }

    /**
     * Najde objednávku podle ID
     */
    public function getOrder(int $id): Order {
        return $this->orderRepository->find($id);
    }

    public function getOrderById(int $id): Order {
        return $this->orderRepository->find($id);
    }
    public function findOrderByPublicData(string $number, string $email): ?Order
    {
        return $this->orderRepository->findByPublicData($number, $email);
    }


    /*
    * Metoda pro hledání objednávky podle ID
    */
    public function findOrderById(int $id): Order{
        return $this->orderRepository->findOrderById($id);
    }

    /**
     * Najde všechny objednávky konkrétního uživatele
     */
    public function findByUser(User $user): array {
        return $this->orderRepository->findAllBy([
            'user_id' => $user->userId,
            'order' => 'created_at DESC'
        ]);
    }


    /*
    *Metoda pro získání počtu objednávek uživatele
    */

    public function getOrdersCountForUser(int $userId):int {
        return $this->orderRepository->getOrdersCountForUser($userId);
    }


    public function findOrdersForUser(int $userId, int $limit, int $offset): array {
        return $this->orderRepository->findOrdersForUser($userId, $limit, $offset);
    }


    /*
    *Metoda pro získání položek objednávky
    */
    public function getOrderItemsByOrderId(int $orderId):array{
        return $this->orderRepository->getOrderItemsByOrderId($orderId);
    }


    
    /**
     * Získá tržby ze všech kategorií
     * 
     */
    public function getRevenueByCategory(array $allowedStatuses = ['paid', 'shipped']): array {
        return $this->orderItemRepository->getRevenueByCategory($allowedStatuses);
    }


    /**
     * Získá tržby z jedné kategorie 
     * 
     */
    public function getRevenueByProduct(int $categoryId, array $allowedStatuses = ['paid', 'shipped']): array {
        return $this->orderItemRepository->getRevenueByProduct($categoryId, $allowedStatuses);
    }

    /**
     * Vrátí objednávky v sestupném pořadí podle ID
     * 
     */

    public function findLatest(int $limit = 5): array {
        return $this->orderRepository->findLatest($limit);
    }

    /**
     * Vrátí počet objednávek (volitelně filtrovaných podle stavu)
     */
    public function getOrdersCount(?string $status = null): int {
        return $this->orderRepository->getOrdersCount($status);
    }

    /**
     * Vrátí stránkovaný seznam objednávek (volitelně filtrovaný)
     */
    public function findOrders(int $limit, int $offset, ?string $status = null): array {
        return $this->orderRepository->findOrders($limit, $offset, $status);
    }

    /**
     * Metoda na zrušení objednávky = nastavení stavu na "cancelled"
     */
    public function cancelOrder(int $id): void
    {
        $this->updateOrderStatus($id, 'cancelled');
    }


    /**
     * Změna stavu objednávky
     */
    public function updateOrderStatus(int $id, string $newStatus): void {
        $order = $this->getOrderById($id);

        if ($order->status === $newStatus) {
            return;
        }
        $order->status = $newStatus;
        $this->orderRepository->persist($order);

        if (!empty($order->email)) {
            $this->sendStatusUpdateEmail($order);
        }
    }
    public function saveOrder(Order $order): void {
        $this->orderRepository->persist($order);
    }
    private function sendConfirmationEmail(Order $order): void {
        $template = $this->templateFactory->createTemplate();
        $template->setFile(__DIR__ . '/../../FrontModule/Presenters/templates/mail/orderEmail.latte');

        $template->order = $order;

        try {
            $template->trackingLink = $this->linkGenerator->link('Front:Order:tracking', ['number' => $order->number]);
        } catch (\Exception $e) {
            $template->trackingLink = '#';
        }

        $mail = new Message();
        $mail->setFrom($this->mailFromEmail, $this->mailFromName);
        $mail->addTo($order->email);
        $mail->setSubject('Potvrzení objednávky č. ' . $order->number);
        $mail->setHtmlBody($template->renderToString());

        $this->mailer->send($mail);
    }
    /**
     * Privátní metoda pro odeslání e-mailu o změně stavu
     */
    public function sendStatusUpdateEmail(Order $order): void {

        switch ($order->status) {
            case 'shipped':
                $statusText = 'Odesláno';
                $subject = 'Vaše objednávka č. ' . $order->number . ' byla odeslána';
                $message = 'Vaše objednávka byla předána dopravci a je na cestě k vám.';
                break;

            case 'completed': // Příklad pro osobní odběr
                $statusText = 'Připraveno k vyzvednutí';
                $subject = 'Objednávka č. ' . $order->number . ' je připravena';
                $message = 'Vaše zboží je připraveno k vyzvednutí';
                break;

            case 'cancelled':
                $statusText = 'Zrušeno';
                $subject = 'Objednávka č. ' . $order->number . ' byla zrušena';
                $message = 'Vaše objednávka byla stornována. Pokud jste již zaplatili, peníze vám vrátíme zpět.';
                break;

            case 'paid':
                $statusText = 'Zaplaceno';
                $subject = 'Platba za objednávku č. ' . $order->number . ' přijata';
                $message = 'Úspěšně jsme přijali vaši platbu. Na objednávce začínáme pracovat.';
                break;

            case 'new':
                return;

            default:
                $statusText = $order->status;
                $subject = 'Změna stavu objednávky č. ' . $order->number;
                $message = 'Stav vaší objednávky byl změněn.';
                break;
        }

        $template = $this->templateFactory->createTemplate();
        $template->setFile(__DIR__ . '/../../FrontModule/Presenters/templates/mail/statusEmail.latte');

        $template->order = $order;
        $template->statusText = $statusText;
        $template->message = $message;

        try {
            $template->trackingLink = $this->linkGenerator->link('Front:Order:tracking', ['number' => $order->number]);
        } catch (\Exception $e) {
            $template->trackingLink = '#';
        }

        $mail = new Message();
        $mail->setFrom($this->mailFromEmail, $this->mailFromName);
        $mail->addTo($order->email);
        $mail->setSubject($subject);
        $mail->setHtmlBody($template->renderToString());

        $this->mailer->send($mail);
    }

}