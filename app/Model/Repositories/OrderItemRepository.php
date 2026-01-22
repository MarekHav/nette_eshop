<?php

namespace App\Model\Repositories;

class OrderItemRepository extends BaseRepository {
  /**
   * Trzby podle kategorii (price * count) pro zaplacene/odeslane objednavky.
   *
   * @param string[] $allowedStatuses
   */
  public function getRevenueByCategory(array $allowedStatuses = ['paid', 'shipped']): array {
    $fluent = $this->connection->select('c.category_id AS category_id, c.title AS category_name, SUM(oi.price * oi.count) AS revenue')
      ->from($this->getTable() . ' oi') // order_item
      ->innerJoin('product p')->on('oi.product_id = p.product_id')
      ->innerJoin('category c')->on('p.category_id = c.category_id');

    if ($allowedStatuses) {
      $fluent->innerJoin('`order` o')->on('oi.order_id = o.order_id')
        ->where('o.status IN %in', $allowedStatuses);
    }

    return $fluent->groupBy('c.category_id')
      ->orderBy('revenue DESC')
      ->fetchAll();
  }

  /**
   * Trzby podle produktu v jedne kategorii (price * count) pro zaplacene/odeslane objednavky.
   *
   * @param string[] $allowedStatuses
   */
  public function getRevenueByProduct(int $categoryId, array $allowedStatuses = ['paid', 'shipped']): array {
    $fluent = $this->connection->select('p.product_id AS product_id, p.title AS product_name, SUM(oi.price * oi.count) AS revenue')
      ->from($this->getTable() . ' oi') // order_item
      ->innerJoin('product p')->on('oi.product_id = p.product_id')
      ->where('p.category_id = %i', $categoryId);

    if ($allowedStatuses) {
      $fluent->innerJoin('`order` o')->on('oi.order_id = o.order_id')
        ->where('o.status IN %in', $allowedStatuses);
    }

    return $fluent->groupBy('p.product_id')
      ->orderBy('revenue DESC')
      ->fetchAll();
  }
}
