<?php

declare(strict_types=1);

namespace WhatsAppCloudApi\Contracts;

use WhatsAppCloudApi\Webhooks\WebhookPayload;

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
