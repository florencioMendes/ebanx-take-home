<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Database;

class UpRepository
{
    public function save(string $note): void
    {
        $statement = Database::instance()->pdo()->prepare('INSERT INTO up_example (note) VALUES (:note)');
        $statement->execute(['note' => $note]);
    }

    public function latest(): ?string
    {
        $value = Database::instance()->pdo()->query('SELECT note FROM up_example ORDER BY id DESC LIMIT 1')->fetchColumn();

        return $value === false ? null : (string) $value;
    }
}
