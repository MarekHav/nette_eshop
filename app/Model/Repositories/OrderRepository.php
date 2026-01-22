<?php

namespace App\Model\Repositories;

use App\Model\Entities\Order;

class OrderRepository extends BaseRepository {
    /**
     * Spočítá objednávky (volitelně filtrované podle stavu).
     */
    public function getOrdersCount(?string $status = null): int {
        $fluent = $this->connection->select('COUNT(*)')
            ->from($this->getTable());

        if ($status) {
            $fluent->where('status = %s', $status);
        }

        return $fluent->fetchSingle();
    }

    /**
     * Najde objednávky pro výpis (s paginátorem a volitelným filtrem).
     */
    public function findOrders(int $limit, int $offset, ?string $status = null): array {
        $fluent = $this->connection->select('*')
            ->from($this->getTable());

        // Pokud je status vyplněn, přidáme podmínku
        if ($status) {
            $fluent->where('status = %s', $status);
        }
        $fluent->orderBy('created_at DESC')
            ->limit($limit)
            ->offset($offset);

        return $this->createEntities($fluent->fetchAll());
    }

    /**
     * Vrátí nejnovější objednávky.
     */
    public function findLatest(int $limit = 5): array {
        $fluent = $this->connection->select('*')
            ->from($this->getTable())
            ->orderBy('order_id DESC')
            ->limit($limit);

        return $this->createEntities($fluent->fetchAll());
    }

    public function getOrdersCountForUser(int $userId): int{
        $fluent = $this->connection->select('COUNT(*)')
            ->from($this->getTable())
            ->where('user_id = %i', $userId);

        return $fluent->fetchSingle();
    }


    public function findOrdersForUser(int $userId, int $limit, int $offset): array {
        $fluent = $this->connection->select('*')
            ->from($this->getTable())
            ->where('user_id = %i', $userId)
            ->orderBy('created_at DESC')
            ->limit($limit)
            ->offset($offset);

        return $this->createEntities($fluent->fetchAll());
    }


    public function getOrderItemsByOrderId(int $orderId):array{
       $fluent = $this->connection->select('id AS order_item_id, order_id, product_id, count, price')
        ->from('order_item')
        ->where('order_id = %i', $orderId);

        return $this->createEntities(
            $fluent->fetchAll(),
            \App\Model\Entities\OrderItem::class,
            'order_item'
        );
    }


    public function findOrderById(int $id): Order{
        $row = $this->connection->select('*')
        ->from($this->getTable())
        ->where('order_id = %i', $id)
        ->fetch();

        if (!$row) {
            throw new \Exception('Entity was not found.');
        }

        return $this->createEntity($row);
    }

    public function findByPublicData(string $number, string $email): ?\App\Model\Entities\Order
    {
        $row = $this->connection->select('*')
            ->from($this->getTable())
            ->where('number = %s', $number)
            ->where('email = %s', $email)
            ->fetch();

        if (!$row) {
            return null;
        }
        return $this->createEntity($row);
    }


    public function cancelOrder(int $id):void{
        $this->connection->update($this->getTable(), [
            'status' => 'cancelled'
        ])->where('order_id = %i', $id)->execute();
    }

}
