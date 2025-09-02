<?php

namespace NetSapiens;

class Config
{
    protected array $config = [];

    public function __construct(array $config = [])
    {
        $this->config = $config;
    }

    // OOP-style setters with method chaining
    public function baseUrl(string $url): self
    {
        $this->config['base_url'] = $url;
        return $this;
    }

    public function accessToken(string $token): self
    {
        $this->config['access_token'] = $token;
        return $this;
    }

    public function timeout(int $seconds): self
    {
        $this->config['timeout'] = $seconds;
        return $this;
    }

    public function verify(bool $verify): self
    {
        $this->config['verify'] = $verify;
        return $this;
    }

    // Traditional variable setters
    public function setBaseUrl(string $url): void
    {
        $this->config['base_url'] = $url;
    }

    public function setAccessToken(string $token): void
    {
        $this->config['access_token'] = $token;
    }

    public function setTimeout(int $seconds): void
    {
        $this->config['timeout'] = $seconds;
    }

    public function setVerify(bool $verify): void
    {
        $this->config['verify'] = $verify;
    }

    // Getters
    public function getBaseUrl(): ?string
    {
        return $this->config['base_url'] ?? $_ENV['NETSAPIENS_BASE_URL'] ?? null;
    }

    public function getAccessToken(): ?string
    {
        return $this->config['access_token'] ?? $_ENV['NETSAPIENS_ACCESS_TOKEN'] ?? null;
    }

    public function getTimeout(): int
    {
        return $this->config['timeout'] ?? 30;
    }

    public function getVerify(): bool
    {
        return $this->config['verify'] ?? false;
    }

    public function toArray(): array
    {
        return [
            'base_url' => $this->getBaseUrl(),
            'access_token' => $this->getAccessToken(),
            'timeout' => $this->getTimeout(),
            'verify' => $this->getVerify(),
        ];
    }

    // Static factory methods
    public static function create(): self
    {
        return new self();
    }

    public static function fromArray(array $config): self
    {
        return new self($config);
    }
}
