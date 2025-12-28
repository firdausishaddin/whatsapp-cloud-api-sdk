<?php

declare(strict_types=1);

namespace CloudApi\WhatsApp\Http;

/**
 * Represents a response from the WhatsApp API.
 */
class Response
{
    public function __construct(
        private readonly array $data,
        private readonly bool $success = true,
        private readonly ?string $messageId = null
    ) {}

    /**
     * Create a successful response.
     */
    public static function success(array $data): self
    {
        $messageId = $data['messages'][0]['id'] ?? null;

        return new self($data, true, $messageId);
    }

    /**
     * Create a failed response.
     */
    public static function failed(array $data): self
    {
        return new self($data, false);
    }

    /**
     * Check if the response was successful.
     */
    public function isSuccess(): bool
    {
        return $this->success;
    }

    /**
     * Check if the response failed.
     */
    public function isFailed(): bool
    {
        return !$this->success;
    }

    /**
     * Get the message ID (for sent messages).
     */
    public function getMessageId(): ?string
    {
        return $this->messageId;
    }

    /**
     * Get the raw response data.
     */
    public function getData(): array
    {
        return $this->data;
    }

    /**
     * Get a specific value from the response.
     */
    public function get(string $key, mixed $default = null): mixed
    {
        return $this->data[$key] ?? $default;
    }

    /**
     * Get contacts from the response.
     */
    public function getContacts(): array
    {
        return $this->data['contacts'] ?? [];
    }

    /**
     * Get messages from the response.
     */
    public function getMessages(): array
    {
        return $this->data['messages'] ?? [];
    }

    /**
     * Convert to array.
     */
    public function toArray(): array
    {
        return [
            'success' => $this->success,
            'message_id' => $this->messageId,
            'data' => $this->data,
        ];
    }
}
