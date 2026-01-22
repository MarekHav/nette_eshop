<?php

namespace App\Model\Repositories;

use App\Model\Entities\Category;

/**
 * Class CategoryRepository - repozitář pro kategorie
 * @package App\Model\Repositories
 */
class CategoryRepository extends BaseRepository{

    /**
     * Metoda získání počtu produktů v kategorii
     * @param Category &$category
     * @return int - počet produktů v kategorii 
     */
    public function getNumberOfProductsInCategory(Category $category): int {
        return (int) $this->connection->select('COUNT(*)')
            ->from('product')
            ->where('category_id = %i', $category->categoryId)
            ->fetchSingle();
    }

    public function findCategoriesWithProducts(?array $params=null,?int $offset=null,?int $limit=null):array {
        $fluent = $this->connection->select('c.*')
        ->from('category c')
        ->innerJoin('product p')->on('p.category_id = c.category_id')
        ->groupBy('c.category_id');

        if ($params) {
            if (isset($params['order'])) {
                $order = $params['order'];
                unset($params['order']);
                if (strpos($order, '.') === false) {
                    $order = 'c.' . $order;
                }
                $fluent->orderBy($order);
            }

            if (!empty($params)) {
                $fluent->where($params);
            }
        }

        return $this->createEntities($fluent->fetchAll($offset, $limit));
    }

}
