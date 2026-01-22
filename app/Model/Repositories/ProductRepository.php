<?php

namespace App\Model\Repositories;

/**
 * Class ProductRepository
 * @package App\Model\Repositories
 */
class ProductRepository extends BaseRepository{

  /**
   * Fulltext-like vyhledávání podle name_search s fallbackem na title.
   *
   * @param string $normalized hledaný řetězec normalizovaný na ASCII/lower
   * @param string $raw původní řetězec pro fallback na title
   * @param int|null $limit
   * @param int|null $offset
   * @return array
   */
  public function searchByName(string $normalized, string $raw, ?int $categoryId = null, int $limit = null, int $offset = null): array {
    $patternNormalized = '%'.$normalized.'%';
    $patternRaw = '%'.$raw.'%';

    $fluent = $this->createFluent()
      ->where('(name_search LIKE %s OR title LIKE %s)', $patternNormalized, $patternRaw)
      ->orderBy('title');

    if ($categoryId !== null){
      $fluent->where('category_id = %i', $categoryId);
    }

    return $this->createEntities($fluent->fetchAll($offset, $limit));
  }


  public function findTopSellers(int $limit = 5): array{
    // Join přímo na order_item a vrátíme produkty v jednom dotazu seřazené podle prodaných ks
    $rows = $this->connection->select('p.*')
      ->from('order_item oi')
      ->innerJoin('product p')->on('p.product_id = oi.product_id')
      ->where('p.stock > 0')
      ->groupBy('oi.product_id')
      ->orderBy('SUM(oi.count) DESC')
      ->limit($limit)
      ->fetchAll();

    return $this->createEntities($rows, null, 'product');
  }

  public function searchByNameCount(string $normalized, string $raw, ?int $categoryId = null):int{
    $patternNormalized = '%'.$normalized.'%';
    $patternRaw = '%'.$raw.'%';

    $fluent = $this->createFluent()
      ->where('(name_search LIKE %s OR title LIKE %s)', $patternNormalized, $patternRaw);

    if ($categoryId !== null){
      $fluent->where('category_id = %i', $categoryId);
    }

    return $fluent->count();

  }


    /**
     * Pomocná metoda, která sestaví SQL dotaz s filtry (DRY princip)
     */
    private function buildFilteredQuery(array $params): \Dibi\Fluent
    {
        $query = $this->createFluent();

        if (isset($params['available'])) {
            if ($params['available'] === true || $params['available'] === 'stock') {
                $query->where('stock > ?', 0);
            } else {
                $query->where('stock <= ?', 0);
            }
            unset($params['available']);
        }

        if (isset($params['order'])) {
            $query->orderBy($params['order']);
            unset($params['order']);
        }

        if (!empty($params)) {
            $query->where($params);
        }

        return $query;
    }

    /**
     * Vrací počet produktů odpovídajících filtru (pro Paginator)
     */
    public function findFilteredProductsCount(array $params = []): int
    {
        return $this->buildFilteredQuery($params)->count();
    }

    /**
     * Vrací samotné produkty (již ořezané pro aktuální stránku)
     */
    public function findFilteredProducts(array $params = [], int $offset = null, int $limit = null): array
    {
        $query = $this->buildFilteredQuery($params);
        return $this->createEntities($query->fetchAll($offset, $limit));
    }

    public function findProductsForStaticCarousel(array $params = null, int $offset = null, int $limit = null): array
    {
      $fluent = $this->createFluent()
        ->where('stock > ?', 0);

      if ($params) {
        if (isset($params['order'])) {
          $fluent->orderBy($params['order']);
          unset($params['order']);
        }

        if (!empty($params)) {
          $fluent->where($params);
        }
      }

      return $this->createEntities($fluent->fetchAll($offset, $limit));
    }
}
