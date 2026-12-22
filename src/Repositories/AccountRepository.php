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

    public function balance(int $accountId): ?int
    {
        $select = <<<SQL
            SELECT balance FROM accounts WHERE id = :id
        SQL;

        $statement = Database::instance()->pdo()->prepare($select);
        $statement->execute(['id' => $accountId]);

        $balance = $statement->fetchColumn();

        return $balance === false ? null : (int) $balance;
    }

    public function debit(int $accountId, int $amount): ?int
    {
        $update = <<<SQL
            UPDATE accounts
            SET balance = balance - :amount
            WHERE id = :id AND balance >= :amount
            RETURNING balance
        SQL;

        $statement = Database::instance()->pdo()->prepare($update);
        $statement->execute(['id' => $accountId, 'amount' => $amount]);

        $balance = $statement->fetchColumn();

        return $balance === false ? null : (int) $balance;
    }

    public function exists(int $accountId): bool
    {
        $select = <<<SQL
            SELECT 1 FROM accounts WHERE id = :id
        SQL;

        $statement = Database::instance()->pdo()->prepare($select);
        $statement->execute(['id' => $accountId]);

        return $statement->fetchColumn() !== false;
    }

    public function truncate(): void
    {
        Database::instance()->pdo()->exec('DELETE FROM accounts');
    }

}
