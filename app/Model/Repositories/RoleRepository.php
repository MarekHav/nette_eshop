<?php

namespace App\Model\Repositories;

/**
 * Class RoleRepository
 * @package App\Model\Repositories
 */
class RoleRepository extends BaseRepository{

    public function find($id)
    {
        $row = $this->connection->select('*')
            ->from($this->getTable())
            ->where($this->mapper->getPrimaryKey($this->getTable()) . ' = %s', $id)
            ->fetch();

        if (!$row) {
            throw new \Exception("Role s ID '$id' nebyla nalezena.");
        }

        return $this->createEntity($row);
    }

}