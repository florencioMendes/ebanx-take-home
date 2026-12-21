<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Database;

class AccountRepository
{
    public function credit(int $accountId, int $amount): int
    {
        $upsert = <<<SQL
            INSERT INTO accounts (id, balance)
            VALUES (:id, :amount)
            ON CONFLICT (id) DO UPDATE
            SET balance = balance + excluded.balance
            RETURNING balance
        SQL;

        $statement = Database::instance()->pdo()->prepare($upsert);
        $statement->execute(['id' => $accountId, 'amount' => $amount]);

        return (int) $statement->fetchColumn();
    }
}
