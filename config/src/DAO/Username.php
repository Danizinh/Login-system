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
     * @return Username[]
     */
    public function listusernames(): array
    {
        $pdo = $this->getPdo();

        $sql = 'SELECT id, name, last_name, email, pass FROM users ORDER BY id ASC';
        $stmt = $pdo->prepare($sql);
        $stmt->execute();

        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $usernames = [];

        foreach ($rows as $row) {
            $usernames[] = new Username(
                isset($row['id']) ? (int) $row['id'] : null,
                (string) $row['name'],
                (string) $row['last_name'],
                (string) $row['email'],
                (string) $row['pass'],
                (string) $row['role'],
                (string) $row['is_active'],
                isset($row['email_verified']) ? (string) $row['email_verified'] : null,
                isset($row['last_login']) ? (string) $row['last_login'] : null,
                (string) $row['created_at'],
                (string) $row['updated_at'],
            );
        }

        return $usernames;
    }
    public function updateUsername(Username $username):void
    {
        $pdo = $this->getPdo();
        $sql = 'UPDATE users SET name = :name, last_name = :last_name, email = :email WHERE id = :id';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'name'=> $username->getName(),
            'last_name'=> $username->getlastName(),
            'email'=> $username->getEmail(),
            'id'=> $username->getId(),
        ]);
    }
        public function deleteUsername(int $id):void
        {
            $pdo = $this->getPdo(); 
            $sql= "DELETE FROM users WHERE id=:id"; 
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                'id' => $id
            ]);
        }
        public function findByEmail(string $email): ?Username
    {
        $pdo = $this->getPdo();

        $sql = 'SELECT id, name, last_name, email, pass FROM users WHERE email = :email LIMIT 1';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':email' => trim($email)]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row === false) {
            return null;
        }

        return new Username(
            isset($row['id']) ? (int) $row['id'] : null,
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

    public function create(Username $username, string $password): int
    {
        $pdo = $this->getPdo();

        $sql = 'INSERT INTO users (name, last_name, email, pass) VALUES (:name, :last_name, :email, :pass)';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':name' => $username->getName(),
            ':last_name' => $username->getlastName(),
            ':email' => $username->getEmail(),
            ':pass' => $password,
        ]);

        $newId = (int) $pdo->lastInsertId();
        $username->setId($newId);

        return $newId;
    }
}

