<?php

declare(strict_types=1);

namespace CloudApi\WhatsApp\Laravel\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use CloudApi\WhatsApp\Exceptions\WebhookException;
use CloudApi\WhatsApp\Laravel\Events\WhatsAppMessageReceived;
use CloudApi\WhatsApp\Laravel\Events\WhatsAppStatusUpdated;
use CloudApi\WhatsApp\WhatsApp;

class WebhookController extends Controller
{
    public function __construct(
        private readonly WhatsApp $whatsapp
    ) {}

    /**
     * Handle webhook verification from Meta.
     */
    public function verify(Request $request): Response
    {
        try {
            $challenge = $this->whatsapp->webhook()->verify($request->query());

            return response($challenge, 200);
        } catch (WebhookException $e) {
            return response($e->getMessage(), 403);
        }
    }

    /**
     * Handle incoming webhook events.
     */
    public function handle(Request $request): Response
    {
        try {
            $signature = $request->header('X-Hub-Signature-256', '');
            $payload = $request->getContent();

            $webhookPayload = $this->whatsapp->webhook()->handle($payload, $signature);

            // Dispatch Laravel events
            if ($webhookPayload->hasMessage()) {
                event(new WhatsAppMessageReceived($webhookPayload));
            }

            if ($webhookPayload->hasStatus()) {
                event(new WhatsAppStatusUpdated($webhookPayload));
            }

            // Call custom handler if configured
            $handlerClass = config('whatsapp.webhook.handler');
            if ($handlerClass && class_exists($handlerClass)) {
                $handler = app($handlerClass);
                $handler->handle($webhookPayload);
            }

            return response('OK', 200);
        } catch (WebhookException $e) {
            report($e);

            return response($e->getMessage(), $e->getCode() ?: 400);
        } catch (\Throwable $e) {
            report($e);

            // Always return 200 to Meta to prevent retries
            return response('OK', 200);
        }
    }
}
