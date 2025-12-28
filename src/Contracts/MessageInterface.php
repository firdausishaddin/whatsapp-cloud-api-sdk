<?php

declare(strict_types=1);

namespace CloudApi\WhatsApp\Contracts;

/**
 * Interface for all WhatsApp message types.
 */
interface MessageInterface
{
    /**
     * Get the message type.
     */
    public function getType(): string;

    /**
     * Convert the message to an array for API payload.
     */
    public function toArray(): array;

    /**
     * Get the recipient phone number.
     */
    public function getTo(): string;

    /**
     * Set the recipient phone number.
     */
    public function setTo(string $phoneNumber): self;
}
