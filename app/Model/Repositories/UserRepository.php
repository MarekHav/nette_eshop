<?php

namespace App\Model\Repositories;

/**
 * Class UserRepository - repozitář pro uživatele
 * @package App\Model\Repositories
 */
class UserRepository extends BaseRepository{
    public function getUsersCount(): int
    {
        return $this->connection->select('COUNT(*)')
            ->from($this->getTable())
            ->fetchSingle();
    }

    public function findUsers(int $limit, int $offset): array
    {
        $fluent = $this->connection->select('*')
            ->from($this->getTable())
            ->orderBy('name ASC') // Seřazeno abecedně
            ->limit($limit)
            ->offset($offset);

        return $this->createEntities($fluent->fetchAll());
    }

    public function getLatestUsers(int $count = 3): array
    {
        $fluent = $this->connection->select('*')
            ->from($this->getTable())
            ->orderBy('user_id DESC') // Nejnovější uživatelé nahoře
            ->limit($count);

        return $this->createEntities($fluent->fetchAll());
    }

}