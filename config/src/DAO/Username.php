<?php

declare(strict_types=1);

require_once __DIR__ . '/../Models/Username.php';

class UsernameDAO
{
    private ?PDO $pdo;

    public function __construct(?PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    private function getPdo(): PDO
    {
        if (!$this->pdo instanceof PDO) {
            throw new RuntimeException('Conexão PDO não disponível.');
        }

        return $this->pdo;
    }

    /**
     * Retorna todos os usuários cadastrados.
     *
     * @return Username[]
     */
    public function listusernames(): array
    {
        $sql = '
            SELECT
                id,
                name,
                last_name,
                email,
                pass,
                role,
                is_active,
                email_verified,
                last_login,
                created_at,
                updated_at
            FROM users
            ORDER BY id ASC
        ';

        $stmt = $this->getPdo()->prepare($sql);
        $stmt->execute();

        $usernames = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $usernames[] = $this->hydrateUsername($row);
        }

        return $usernames;
    }

    public function updateUsername(Username $username): void
    {
        $sql = '
            UPDATE users
            SET
                name = :name,
                last_name = :last_name,
                email = :email
            WHERE id = :id
        ';

        $stmt = $this->getPdo()->prepare($sql);
        $stmt->execute([
            ':name' => $username->getName(),
            ':last_name' => $username->getlastName(),
            ':email' => $username->getEmail(),
            ':id' => $username->getId(),
        ]);
    }

    public function deleteUsername(int $id): void
    {
        $sql = 'DELETE FROM users WHERE id = :id';

        $stmt = $this->getPdo()->prepare($sql);
        $stmt->execute([':id' => $id]);
    }

    public function findByEmail(string $email): ?Username
    {
        $sql = '
            SELECT
                id,
                name,
                last_name,
                email,
                pass,
                role,
                is_active,
                email_verified,
                last_login,
                created_at,
                updated_at
            FROM users
            WHERE email = :email
            LIMIT 1
        ';

        $stmt = $this->getPdo()->prepare($sql);
        $stmt->execute([':email' => trim($email)]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row === false) {
            return null;
        }

        return $this->hydrateUsername($row);
    }

    public function create(Username $username, string $password): int
    {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        if ($passwordHash === false) {
            throw new RuntimeException('Não foi possível proteger a senha.');
        }

        $sql = '
            INSERT INTO users (name, last_name, email, pass)
            VALUES (:name, :last_name, :email, :pass)
        ';

        $stmt = $this->getPdo()->prepare($sql);
        $stmt->execute([
            ':name' => $username->getName(),
            ':last_name' => $username->getlastName(),
            ':email' => $username->getEmail(),
            ':pass' => $passwordHash,
        ]);

        $newId = (int) $this->getPdo()->lastInsertId();
        $username->setId($newId);

        return $newId;
    }

    /**
     * Converte uma linha do banco em um objeto Username.
     *
     * @param array<string, mixed> $row
     */
    private function hydrateUsername(array $row): Username
    {
        return new Username(
            (int) $row['id'],
            (string) $row['name'],
            (string) $row['last_name'],
            (string) $row['email'],
            (string) $row['pass'],
            (string) $row['role'],
            (string) $row['is_active'],
            isset($row['email_verified']) ? (string) $row['email_verified'] : null,
            isset($row['last_login']) ? (string) $row['last_login'] : null,
            (string) $row['created_at'],
            (string) $row['updated_at']
        );
    }
}
