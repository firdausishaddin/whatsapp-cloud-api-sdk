<?php

declare(strict_types=1);

namespace CloudApi\WhatsApp\Messages;

use CloudApi\WhatsApp\Enums\MessageType;

/**
 * A simple text message.
 */
class TextMessage extends Message
{
    private string $body;
    private bool $previewUrl = false;

    public function __construct(string $body = '')
    {
        $this->body = $body;
    }

    /**
     * Create a new text message.
     */
    public static function create(string $body = ''): self
    {
        return new self($body);
    }

    /**
     * Set the message body.
     */
    public function body(string $body): self
    {
        $this->body = $body;

        return $this;
    }

    /**
     * Get the message body.
     */
    public function getBody(): string
    {
        return $this->body;
    }

    /**
     * Enable URL preview in the message.
     */
    public function withPreview(): self
    {
        $this->previewUrl = true;

        return $this;
    }

    /**
     * Disable URL preview in the message.
     */
    public function withoutPreview(): self
    {
        $this->previewUrl = false;

        return $this;
    }

    /**
     * {@inheritdoc}
     */
    public function getType(): string
    {
        return MessageType::TEXT->value;
    }

    /**
     * {@inheritdoc}
     */
    protected function getPayload(): array
    {
        return [
            'body' => $this->body,
            'preview_url' => $this->previewUrl,
        ];
    }
}
