<?php

declare(strict_types=1);

namespace CloudApi\WhatsApp\Laravel\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use CloudApi\WhatsApp\Webhooks\WebhookPayload;

/**
 * Event dispatched when a WhatsApp message is received.
 */
class WhatsAppMessageReceived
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
        return $this->payload->getMessageId();
    }

    /**
     * Get the sender's phone number.
     */
    public function getFrom(): ?string
    {
        return $this->payload->getFrom();
    }

    /**
     * Get the sender's name.
     */
    public function getSenderName(): ?string
    {
        return $this->payload->getSenderName();
    }

    /**
     * Get the text message content.
     */
    public function getText(): ?string
    {
        return $this->payload->getText();
    }

    /**
     * Check if this is a text message.
     */
    public function isText(): bool
    {
        return $this->payload->getText() !== null;
    }

    /**
     * Check if this is a media message.
     */
    public function isMedia(): bool
    {
        return $this->payload->getMedia() !== null;
    }

    /**
     * Check if this is an interactive response.
     */
    public function isInteractive(): bool
    {
        return $this->payload->getInteractiveResponse() !== null;
    }
}
