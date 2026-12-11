
<?php

class audit_logs
{
    private ?int $id;
    private string $action;
    private string $ip_address;
    private string $user_agent;
    private string $created_at;

    public function __construct(
        ?int $id,
        string $action,
        string $ip_address,
        string $user_agent,
        string $created_at
    ) {
        $this->id = $id;
        $this->setAction($action);
        $this->setIpAddress($ip_address);
        $this->setUserAgent($user_agent);
        $this->setCreatedAt($created_at);
    }
    public function getId(): ?int
    {
        return $this->id;
    }
    public function setId(int $newId): void
    {
        $this->id = $newId;
    }
    public function getAction(): string
    {
        return $this->action;
    }
    public function setAction(string $newAction): void
    {
        $this->action = trim($newAction);
    }
    public function getIpAddress(): string
    {
        return $this->ip_address;
    }
    public function setIpAddress(string $newIpAddress): void
    {
        $this->ip_address = trim($newIpAddress);
    }
    public function getUserAgent(): string
    {
        return $this->user_agent;
    }
    public function setUserAgent(string $newUserAgent): void
    {
        $this->user_agent = trim($newUserAgent);
    }
    public function getCreatedAt(): string
    {
        return $this->created_at;
    }
    public function setCreatedAt(string $newCreatedAt): void
    {
        $this->created_at = trim($newCreatedAt);
    }
}