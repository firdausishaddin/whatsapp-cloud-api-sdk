<?php

declare(strict_types=1);

namespace CloudApi\WhatsApp\Laravel\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use CloudApi\WhatsApp\Enums\MessageStatus;
use CloudApi\WhatsApp\Webhooks\WebhookPayload;

/**
 * Event dispatched when a WhatsApp message status is updated.
 */
class WhatsAppStatusUpdated
{
    use Dispatchable;
    use InteractsWithSockets;
    use SerializesModels;

    public function __construct(
        public readonly WebhookPayload $payload
    ) {}

    /**
     * Get the message ID.
     */
    public function getMessageId(): ?string
    {
        return $this->payload->getStatusMessageId();
    }

    /**
     * Get the status.
     */
    public function getStatus(): ?MessageStatus
    {
        return $this->payload->getStatusValue();
    }

    /**
     * Get the recipient ID.
     */
    public function getRecipientId(): ?string
    {
        return $this->payload->getStatusRecipientId();
    }

    /**
     * Check if message was sent.
     */
    public function isSent(): bool
    {
        return $this->getStatus() === MessageStatus::SENT;
    }

    /**
     * Check if message was delivered.
     */
    public function isDelivered(): bool
    {
        return $this->getStatus() === MessageStatus::DELIVERED;
    }

    /**
     * Check if message was read.
     */
    public function isRead(): bool
    {
        return $this->getStatus() === MessageStatus::READ;
    }

    /**
     * Check if message failed.
     */
    public function isFailed(): bool
    {
        return $this->getStatus() === MessageStatus::FAILED;
    }

    /**
     * Get errors if failed.
     */
    public function getErrors(): array
    {
        return $this->payload->getErrors();
    }
}
