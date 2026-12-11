<?php

class users_sessions 
{
    private  ?int $id;
    private  int $user_id;
    private  string $token_hash;
    private  string $ip_address;
    private  string $user_agent;
    private  string $expires_at;
    private  string $created_at;

    public function __construct(
        ?int $id,
        int $user_id,
        string $token_hash,
        string $ip_address,
        string $user_agent,
        string $expires_at,
        string $created_at
    ) {
        $this->id = $id;
        $this->user_id = $user_id;
        $this->token_hash = $token_hash;
        $this->ip_address = $ip_address;
        $this->user_agent = $user_agent;
        $this->expires_at = $expires_at;
        $this->created_at = $created_at;
    }
    public function getId(): ?int
    {
        return $this->id;
    } 
    public function setId(int $newId): void
    {
        $this->id = $newId;
    }
    public function getUserId(): int
    {
        return $this->user_id;
    }
    public function setUserId(int $newUserId): void
    {
        $this->user_id = $newUserId;
    }
    public function getTokenHash(): string
    {
        return $this->token_hash;
    }
    public function setTokenHash(string $newTokenHash): void
    {
        $this->token_hash = $newTokenHash;
    }
    public function getIpAddress(): string
    {
        return $this->ip_address;
    }
    public function setIpAddress(string $newIpAddress): void
    {
        $this->ip_address = $newIpAddress;
    }
    public function getUserAgent(): string
    {
        return $this->user_agent;
    }
    public function setUserAgent(string $newUserAgent): void
    {
        $this->user_agent = $newUserAgent;
    }
    public function getExpiresAt(): string
    {
        return $this->expires_at;
    }
    public function setExpiresAt(string $newExpiresAt): void
    {
        $this->expires_at = $newExpiresAt;
    }
    public function getCreatedAt(): string
    {
        return $this->created_at;
    }
    public function setCreatedAt(string $newCreatedAt): void
    {
        $this->created_at = $newCreatedAt;
    }
}