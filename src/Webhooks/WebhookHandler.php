<?php

declare(strict_types=1);

namespace CloudApi\WhatsApp\Webhooks;

use Closure;
use Psr\Log\LoggerInterface;
use Psr\Log\NullLogger;
use CloudApi\WhatsApp\Enums\WebhookEvent;
use CloudApi\WhatsApp\Exceptions\WebhookException;

/**
 * Handles incoming WhatsApp webhooks.
 */
class WebhookHandler
{
    private string $verifyToken;
    private ?string $appSecret = null;
    private LoggerInterface $logger;
    private array $handlers = [];
    private ?Closure $catchAllHandler = null;

    public function __construct(
        string $verifyToken,
        ?string $appSecret = null,
        ?LoggerInterface $logger = null
    ) {
        $this->verifyToken = $verifyToken;
        $this->appSecret = $appSecret;
        $this->logger = $logger ?? new NullLogger();
    }

    /**
     * Handle webhook verification (GET request from Meta).
     */
    public function verify(array $query): string
    {
        $mode = $query['hub_mode'] ?? null;
        $token = $query['hub_verify_token'] ?? null;
        $challenge = $query['hub_challenge'] ?? null;

        $this->logger->debug('Webhook verification request', [
            'mode' => $mode,
            'token' => $token ? '***' : null,
        ]);

        if ($mode === 'subscribe' && $token === $this->verifyToken) {
            $this->logger->info('Webhook verified successfully');

            return $challenge ?? '';
        }

        $this->logger->warning('Webhook verification failed');

        throw WebhookException::verificationFailed();
    }

    /**
     * Verify the webhook signature.
     */
    public function verifySignature(string $payload, string $signature): bool
    {
        if (!$this->appSecret) {
            $this->logger->warning('App secret not configured, skipping signature verification');

            return true;
        }

        // Remove 'sha256=' prefix
        $expectedSignature = str_replace('sha256=', '', $signature);

        // Calculate signature
        $calculatedSignature = hash_hmac('sha256', $payload, $this->appSecret);

        $isValid = hash_equals($calculatedSignature, $expectedSignature);

        if (!$isValid) {
            $this->logger->warning('Invalid webhook signature');
        }

        return $isValid;
    }

    /**
     * Process the webhook payload.
     */
    public function handle(string $payload, ?string $signature = null): WebhookPayload
    {
        // Verify signature if app secret is configured
        if ($this->appSecret && $signature) {
            if (!$this->verifySignature($payload, $signature)) {
                throw WebhookException::invalidSignature();
            }
        }

        $webhookPayload = WebhookPayload::fromJson($payload);

        if (!$webhookPayload->isValid()) {
            $this->logger->warning('Invalid webhook payload received');
            throw WebhookException::invalidPayload('Not a valid WhatsApp webhook');
        }

        $event = $webhookPayload->getEventType();

        $this->logger->info('Webhook received', [
            'event' => $event->value,
            'from' => $webhookPayload->getFrom(),
            'message_id' => $webhookPayload->getMessageId(),
        ]);

        // Call registered handlers
        $this->dispatchToHandlers($webhookPayload, $event);

        return $webhookPayload;
    }

    /**
     * Register a handler for a specific event.
     */
    public function on(WebhookEvent $event, Closure $handler): self
    {
        if (!isset($this->handlers[$event->value])) {
            $this->handlers[$event->value] = [];
        }

        $this->handlers[$event->value][] = $handler;

        return $this;
    }

    /**
     * Register a handler for message received events.
     */
    public function onMessage(Closure $handler): self
    {
        return $this->on(WebhookEvent::MESSAGE_RECEIVED, $handler);
    }

    /**
     * Register a handler for text messages.
     */
    public function onTextMessage(Closure $handler): self
    {
        return $this->on(WebhookEvent::MESSAGE_RECEIVED, function (WebhookPayload $payload) use ($handler) {
            if ($payload->getText() !== null) {
                $handler($payload);
            }
        });
    }

    /**
     * Register a handler for media messages.
     */
    public function onMediaMessage(Closure $handler): self
    {
        return $this->on(WebhookEvent::MESSAGE_RECEIVED, function (WebhookPayload $payload) use ($handler) {
            if ($payload->getMedia() !== null) {
                $handler($payload);
            }
        });
    }

    /**
     * Register a handler for interactive responses (button clicks, list selections).
     */
    public function onInteractive(Closure $handler): self
    {
        return $this->on(WebhookEvent::MESSAGE_RECEIVED, function (WebhookPayload $payload) use ($handler) {
            if ($payload->getInteractiveResponse() !== null) {
                $handler($payload);
            }
        });
    }

    /**
     * Register a handler for button responses.
     */
    public function onButton(Closure $handler): self
    {
        return $this->on(WebhookEvent::MESSAGE_RECEIVED, function (WebhookPayload $payload) use ($handler) {
            $response = $payload->getInteractiveResponse();
            if ($response && $response['type'] === 'button') {
                $handler($payload);
            }
        });
    }

    /**
     * Register a handler for list responses.
     */
    public function onListReply(Closure $handler): self
    {
        return $this->on(WebhookEvent::MESSAGE_RECEIVED, function (WebhookPayload $payload) use ($handler) {
            $response = $payload->getInteractiveResponse();
            if ($response && $response['type'] === 'list') {
                $handler($payload);
            }
        });
    }

    /**
     * Register a handler for status updates.
     */
    public function onStatus(Closure $handler): self
    {
        foreach ([
            WebhookEvent::MESSAGE_SENT,
            WebhookEvent::MESSAGE_DELIVERED,
            WebhookEvent::MESSAGE_READ,
            WebhookEvent::MESSAGE_FAILED,
            WebhookEvent::STATUS_UPDATE,
        ] as $event) {
            $this->on($event, $handler);
        }

        return $this;
    }

    /**
     * Register a handler for message delivered events.
     */
    public function onDelivered(Closure $handler): self
    {
        return $this->on(WebhookEvent::MESSAGE_DELIVERED, $handler);
    }

    /**
     * Register a handler for message read events.
     */
    public function onRead(Closure $handler): self
    {
        return $this->on(WebhookEvent::MESSAGE_READ, $handler);
    }

    /**
     * Register a handler for message failed events.
     */
    public function onFailed(Closure $handler): self
    {
        return $this->on(WebhookEvent::MESSAGE_FAILED, $handler);
    }

    /**
     * Register a catch-all handler.
     */
    public function catchAll(Closure $handler): self
    {
        $this->catchAllHandler = $handler;

        return $this;
    }

    /**
     * Dispatch the payload to registered handlers.
     */
    private function dispatchToHandlers(WebhookPayload $payload, WebhookEvent $event): void
    {
        $handlers = $this->handlers[$event->value] ?? [];

        foreach ($handlers as $handler) {
            try {
                $handler($payload);
            } catch (\Throwable $e) {
                $this->logger->error('Error in webhook handler', [
                    'event' => $event->value,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        // Call catch-all handler
        if ($this->catchAllHandler) {
            try {
                ($this->catchAllHandler)($payload, $event);
            } catch (\Throwable $e) {
                $this->logger->error('Error in catch-all handler', [
                    'error' => $e->getMessage(),
                ]);
            }
        }
    }

    /**
     * Get the verify token.
     */
    public function getVerifyToken(): string
    {
        return $this->verifyToken;
    }
}
