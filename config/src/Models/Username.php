<?php

declare(strict_types=1);

class Username
{
    private ?int $id;
    private string $name;
    private string $lastName;
    private string $email;
    private ?string $pass;
    private string $role;
    private string $is_active;
    private ?string $email_verified;
    private ?string $last_login;
    private string $created_at;
    private string $updated_at;

    public function __construct(
        ?int $id,
        string $name,
        string $lastName,
        string $email,
        ?string $pass,
        string $role,
        string $is_active,
        ?string $email_verified,
        ?string $last_login,
        string $created_at,
        string $updated_at,
    ) {
        $this->id = $id;
        $this->setName($name);
        $this->setlastName($lastName);
        $this->setEmail($email);
        $this->pass = $pass;
        $this->role = $role;
        $this->is_active = $is_active;
        $this->setEmailVerified($email_verified);
        $this->setLastLogin($last_login);
        $this->created_at = $created_at;
        $this->updated_at = $updated_at;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $newId): void
    {
        $this->id = $newId;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $newName): void
    {
        $this->name = trim($newName);
    }

    public function getlastName(): string
    {
        return $this->lastName;
    }

    public function setlastName(string $newLastName): void
    {
        $this->lastName = trim($newLastName);
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $newEmail): void
    {
        $this->email = trim($newEmail);
    }

    public function emailVerified(): ?string
    {
        return $this->email_verified;
    }

    public function setEmailVerified(?string $newEmailVerified): void
    {
        $this->email_verified = $newEmailVerified !== null ? trim($newEmailVerified) : null;
    }

    public function getPass(): ?string
    {
        return $this->pass;
    }

    public function setPass(?string $newPass): void
    {
        $this->pass = $newPass;
    }

    public function getRole(): string
    {
        return $this->role;
    }

    public function setRole(string $newRole): void
    {
        $this->role = trim($newRole);
    }

    public function isActive(): string
    {
        return $this->is_active;
    }

    public function setIsActive(string $newIsActive): void
    {
        $this->is_active = trim($newIsActive);
    }

    public function lastLogin(): ?string
    {
        return $this->last_login;
    }

    public function setLastLogin(?string $newLastLogin): void
    {
        $this->last_login = $newLastLogin !== null ? trim($newLastLogin) : null;
    }

    public function createdAt(): string
    {
        return $this->created_at;
    }

    public function setCreatedAt(string $newCreatedAt): void
    {
        $this->created_at = trim($newCreatedAt);
    }

    public function updatedAt(): string
    {
        return $this->updated_at;
    }

    public function setUpdatedAt(string $newUpdatedAt): void
    {
        $this->updated_at = trim($newUpdatedAt);
    }
}