<?php

declare(strict_types=1);

namespace CloudApi\WhatsApp\Messages;

use CloudApi\WhatsApp\Contracts\MessageInterface;
use CloudApi\WhatsApp\Enums\MessageType;

/**
 * Base class for all WhatsApp messages.
 */
abstract class Message implements MessageInterface
{
    protected string $to = '';
    protected ?string $replyToMessageId = null;

    /**
     * Get the message type.
     */
    abstract public function getType(): string;

    /**
     * Get the message-specific payload.
     */
    abstract protected function getPayload(): array;

    /**
     * Get the recipient phone number.
     */
    public function getTo(): string
    {
        return $this->to;
    }

    /**
     * Set the recipient phone number.
     */
    public function setTo(string $phoneNumber): self
    {
        // Remove any non-numeric characters except the leading +
        $this->to = preg_replace('/[^0-9]/', '', $phoneNumber);

        return $this;
    }

    /**
     * Static method to set recipient (fluent API).
     */
    public function to(string $phoneNumber): self
    {
        return $this->setTo($phoneNumber);
    }

    /**
     * Set the message ID to reply to.
     */
    public function replyTo(string $messageId): self
    {
        $this->replyToMessageId = $messageId;

        return $this;
    }

    /**
     * Convert the message to an array for the API.
     */
    public function toArray(): array
    {
        $payload = [
            'messaging_product' => 'whatsapp',
            'recipient_type' => 'individual',
            'to' => $this->to,
            'type' => $this->getType(),
            $this->getType() => $this->getPayload(),
        ];

        if ($this->replyToMessageId) {
            $payload['context'] = [
                'message_id' => $this->replyToMessageId,
            ];
        }

        return $payload;
    }
}
