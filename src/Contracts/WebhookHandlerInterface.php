<?php

declare(strict_types=1);

namespace CloudApi\WhatsApp\Contracts;

use CloudApi\WhatsApp\Webhooks\WebhookPayload;

/**
 * Interface for webhook handlers.
 */
interface WebhookHandlerInterface
{
    /**
     * Handle an incoming webhook payload.
     */
    public function handle(WebhookPayload $payload): void;

    /**
     * Check if this handler can handle the given payload.
     */
    public function canHandle(WebhookPayload $payload): bool;
}
