<?php

namespace NetSapiens;

class Response implements \ArrayAccess
{
    private bool $success;
    private int $status;
    private ?array $data;
    private ?string $error;

    public function __construct(bool $success, int $status, ?array $data = null, ?string $error = null)
    {
        $this->success = $success;
        $this->status = $status;
        $this->data = $data;
        $this->error = $error;
    }

    public function __get(string $name)
    {
        return match($name) {
            'success' => $this->success,
            'status', 'status_code' => $this->status,
            'data', 'bodyData' => $this->data,
            'error' => $this->error,
            default => $this->data[$name] ?? null
        };
    }

    public function isSuccess(): bool
    {
        return $this->success;
    }

    public function getStatus(): int
    {
        return $this->status;
    }

    public function getData(): ?array
    {
        return $this->data;
    }

    public function getError(): ?string
    {
        return $this->error;
    }

    public function toArray(): array
    {
        return [
            'success' => $this->success,
            'status' => $this->status,
            'data' => $this->data,
            'error' => $this->error,
        ];
    }

    // ArrayAccess implementation
    public function offsetExists($offset): bool
    {
        return isset($this->toArray()[$offset]);
    }

    public function offsetGet($offset)
    {
        return $this->toArray()[$offset] ?? null;
    }

    public function offsetSet($offset, $value): void
    {
        // Read-only response object
    }

    public function offsetUnset($offset): void
    {
        // Read-only response object
    }
}
