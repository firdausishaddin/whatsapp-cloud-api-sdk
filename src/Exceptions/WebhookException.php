<?php

declare(strict_types=1);

namespace CloudApi\WhatsApp\Exceptions;

/**
 * Exception thrown when webhook processing fails.
 */
class WebhookException extends WhatsAppException
{
    public static function invalidSignature(): self
    {
        return new self(
            'Invalid webhook signature. The request may have been tampered with.',
            401
        );
    }

    public static function invalidPayload(string $reason = ''): self
    {
        $message = 'Invalid webhook payload';
        if ($reason) {
            $message .= ": {$reason}";
        }

        return new self($message, 400);
    }

    public static function missingVerifyToken(): self
    {
        return new self(
            'Webhook verify token is required for webhook verification.',
            400
        );
    }

    public static function verificationFailed(): self
    {
        return new self(
            'Webhook verification failed. The verify token does not match.',
            401
        );
    }

    public static function handlerNotFound(string $event): self
    {
        return new self(
            "No handler registered for webhook event: {$event}",
            404,
            null,
            ['event' => $event]
        );
    }
}
