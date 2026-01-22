<?php

namespace App\AdminModule\Components\OrderEditForm;

use App\Model\Entities\Order;
use App\Model\Facades\OrdersFacade;
use Nette;
use Nette\Application\UI\Form;
use Nette\Forms\Controls\SubmitButton;
use Nette\SmartObject;
use Nextras\FormsRendering\Renderers\Bs4FormRenderer;
use Nextras\FormsRendering\Renderers\FormLayout;

/**
 * Class OrderEditForm
 * @package App\AdminModule\Components\OrderEditForm
 */
class OrderEditForm extends Form
{
    use SmartObject;

    /** @var callable[] $onFinished */
    public array $onFinished = [];
    /** @var callable[] $onFailed */
    public array $onFailed = [];
    /** @var callable[] $onCancel */
    public array $onCancel = [];

    private OrdersFacade $orderFacade;

    public function __construct(OrdersFacade $orderFacade, Nette\ComponentModel\IContainer $parent = null, string $name = null)
    {
        parent::__construct($parent, $name);
        $this->setRenderer(new Bs4FormRenderer(FormLayout::VERTICAL));
        $this->orderFacade = $orderFacade;
        $this->createSubcomponents();
    }

    private function createSubcomponents(): void
    {
        $orderId = $this->addHidden('primaryId');

        // --- 1. SKUPINA: STAV OBJEDNÁVKY---
        $this->addGroup('Stav objednávky');

        $statuses = [
            'new' => 'Nová (New)',
            'paid' => 'Zaplaceno (Paid)',
            'shipped' => 'Odesláno (Shipped)',
            'cancelled' => 'Zrušeno (Cancelled)',
            'completed' => 'Vyřízeno (Completed)',
        ];

        $this->addSelect('status', 'Aktuální stav', $statuses)
            ->setRequired('Musíte vybrat stav objednávky.')
            ->setPrompt('-- vyberte stav --');

        // --- 2. SKUPINA: ADRESA ---
        $this->addGroup('Adresa doručení');

        $this->addText('street', 'Ulice a číslo popisné')
            ->setRequired('Zadejte ulici.');

        $this->addText('city', 'Město')
            ->setRequired('Zadejte město.');

        $this->addText('zip', 'PSČ')
            ->setRequired('Zadejte PSČ.');

        $this->addGroup('Kontakt');

        $this->addEmail('email', 'Kontaktní e-mail')
            ->setRequired('Zadejte e-mail.')
            ->addRule(Form::EMAIL, 'Zadejte platný e-mail.');

        $this->addGroup(null);

        $this->addSubmit('ok', 'Uložit změny')
            ->setHtmlAttribute('class', 'btn btn-primary')
            ->onClick[] = function (SubmitButton $button) {
            // Logika uložení
            $values = $this->getValues('array');
            $id = (int) ($values['primaryId'] ?? 0);

            if ($id <= 0) {
                $this->onFailed('Chyba: Formulář neodeslal platné ID objednávky.');
                return;
            }
            $order = $this->orderFacade->getOrderById($id);

            if (!$order) {
                $this->onFailed("Objednávka s ID $id nebyla nalezena.");
                return;
            }
            $originalStatus = $order->status;
            // Update hodnot
            $order->status = (string) $values['status'];
            $order->email = (string) $values['email'];
            $order->street = (string) $values['street'];
            $order->city = (string) $values['city'];
            $order->zip = (string) $values['zip'];

            try {
                $this->orderFacade->saveOrder($order);
                if ($originalStatus !== $order->status) {
                    $this->orderFacade->sendStatusUpdateEmail($order);
                }
                $this->onFinished('Objednávka byla úspěšně aktualizována.');
            } catch (Nette\Application\AbortException $e) {
                throw $e;
            } catch (\Exception $e) {
                $this->onFailed('Chyba DB: ' . $e->getMessage());
                \Tracy\Debugger::log($e);
            }
        };

        $this->addSubmit('storno', 'Zrušit')
            ->setHtmlAttribute('class', 'btn btn-secondary ml-2')
            ->setValidationScope([$orderId])
            ->onClick[] = function (SubmitButton $button) {
            $this->onCancel();
        };
    }

    public function setDefaults($values, bool $erase = false): self
    {
        if (is_array($values) || $values instanceof \Traversable) {
            $data = (array) $values;
            if (isset($data['id'])) {
                $data['primaryId'] = $data['id'];
            }
            return parent::setDefaults($data, $erase);
        }

        return parent::setDefaults($values, $erase);
    }
}