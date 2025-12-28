<?php

declare(strict_types=1);

namespace CloudApi\WhatsApp;

use Psr\Log\LoggerInterface;
use Psr\Log\NullLogger;
use CloudApi\WhatsApp\Contracts\MessageInterface;
use CloudApi\WhatsApp\Exceptions\AuthenticationException;
use CloudApi\WhatsApp\Exceptions\ValidationException;
use CloudApi\WhatsApp\Http\HttpClient;
use CloudApi\WhatsApp\Http\Response;
use CloudApi\WhatsApp\Messages\InteractiveMessage;
use CloudApi\WhatsApp\Messages\LocationMessage;
use CloudApi\WhatsApp\Messages\MediaMessage;
use CloudApi\WhatsApp\Messages\TemplateMessage;
use CloudApi\WhatsApp\Messages\TextMessage;
use CloudApi\WhatsApp\Templates\TemplateManager;
use CloudApi\WhatsApp\Webhooks\WebhookHandler;

/**
 * Main WhatsApp Cloud API client.
 *
 * @example
 * ```php
 * $whatsapp = new WhatsApp([
 *     'access_token' => 'your-access-token',
 *     'phone_number_id' => 'your-phone-number-id',
 * ]);
 *
 * // Send a text message
 * $whatsapp->send(
 *     TextMessage::create('Hello, World!')
 *         ->to('60123456789')
 * );
 * ```
 */
class WhatsApp
{
    private HttpClient $http;
    private string $phoneNumberId;
    private ?string $businessAccountId;
    private LoggerInterface $logger;
    private ?WebhookHandler $webhookHandler = null;
    private ?TemplateManager $templateManager = null;
    private array $config;

    /**
     * Create a new WhatsApp client.
     *
     * @param array $config Configuration options:
     *   - access_token: (required) The access token from Meta
     *   - phone_number_id: (required) The phone number ID
     *   - business_account_id: (optional) The business account ID
     *   - api_version: (optional) API version (default: v18.0)
     *   - timeout: (optional) Request timeout in seconds (default: 30)
     *   - verify_token: (optional) Webhook verify token
     *   - app_secret: (optional) App secret for webhook signature verification
     */
    public function __construct(array $config)
    {
        $this->validateConfig($config);

        $this->config = $config;
        $this->phoneNumberId = $config['phone_number_id'];
        $this->businessAccountId = $config['business_account_id'] ?? null;
        $this->logger = $config['logger'] ?? new NullLogger();

        $this->http = new HttpClient(
            accessToken: $config['access_token'],
            apiVersion: $config['api_version'] ?? 'v18.0',
            timeout: $config['timeout'] ?? 30,
            retryAttempts: $config['retry_attempts'] ?? 3,
            retryDelay: $config['retry_delay'] ?? 1000,
            logger: $this->logger,
        );

        // Initialize webhook handler if verify token is provided
        if (isset($config['verify_token'])) {
            $this->webhookHandler = new WebhookHandler(
                $config['verify_token'],
                $config['app_secret'] ?? null,
                $this->logger
            );
        }
    }

    /**
     * Validate the configuration.
     */
    private function validateConfig(array $config): void
    {
        if (empty($config['access_token'])) {
            throw AuthenticationException::missingToken();
        }

        if (empty($config['phone_number_id'])) {
            throw AuthenticationException::invalidPhoneNumberId();
        }
    }

    /**
     * Send a message.
     */
    public function send(MessageInterface $message): Response
    {
        if (empty($message->getTo())) {
            throw ValidationException::requiredField('to');
        }

        $endpoint = "{$this->phoneNumberId}/messages";
        $payload = $message->toArray();

        $this->logger->debug('Sending message', [
            'to' => $message->getTo(),
            'type' => $message->getType(),
        ]);

        $response = $this->http->post($endpoint, $payload);

        return Response::success($response);
    }

    /**
     * Send a text message (convenience method).
     */
    public function sendText(string $to, string $message, bool $previewUrl = false): Response
    {
        $textMessage = TextMessage::create($message)->to($to);

        if ($previewUrl) {
            $textMessage->withPreview();
        }

        return $this->send($textMessage);
    }

    /**
     * Send a template message (convenience method).
     */
    public function sendTemplate(
        string $to,
        string $templateName,
        string $language = 'en',
        array $bodyParams = [],
        ?array $headerParams = null
    ): Response {
        $template = TemplateMessage::create($templateName, $language)->to($to);

        if (!empty($bodyParams)) {
            $template->body(...$bodyParams);
        }

        if ($headerParams) {
            if (isset($headerParams['image'])) {
                $template->headerImage($headerParams['image']);
            } elseif (isset($headerParams['video'])) {
                $template->headerVideo($headerParams['video']);
            } elseif (isset($headerParams['document'])) {
                $template->headerDocument(
                    $headerParams['document'],
                    $headerParams['filename'] ?? null
                );
            } elseif (isset($headerParams['text'])) {
                $template->headerText(...(array) $headerParams['text']);
            }
        }

        return $this->send($template);
    }

    /**
     * Send an image (convenience method).
     */
    public function sendImage(string $to, string $url, ?string $caption = null): Response
    {
        $message = MediaMessage::image()->url($url)->to($to);

        if ($caption) {
            $message->caption($caption);
        }

        return $this->send($message);
    }

    /**
     * Send a document (convenience method).
     */
    public function sendDocument(string $to, string $url, ?string $filename = null, ?string $caption = null): Response
    {
        $message = MediaMessage::document()->url($url)->to($to);

        if ($filename) {
            $message->filename($filename);
        }

        if ($caption) {
            $message->caption($caption);
        }

        return $this->send($message);
    }

    /**
     * Send a video (convenience method).
     */
    public function sendVideo(string $to, string $url, ?string $caption = null): Response
    {
        $message = MediaMessage::video()->url($url)->to($to);

        if ($caption) {
            $message->caption($caption);
        }

        return $this->send($message);
    }

    /**
     * Send an audio (convenience method).
     */
    public function sendAudio(string $to, string $url): Response
    {
        return $this->send(
            MediaMessage::audio()->url($url)->to($to)
        );
    }

    /**
     * Send a location (convenience method).
     */
    public function sendLocation(
        string $to,
        float $latitude,
        float $longitude,
        ?string $name = null,
        ?string $address = null
    ): Response {
        $message = LocationMessage::create($latitude, $longitude)->to($to);

        if ($name) {
            $message->name($name);
        }

        if ($address) {
            $message->address($address);
        }

        return $this->send($message);
    }

    /**
     * Send buttons (convenience method).
     */
    public function sendButtons(
        string $to,
        string $body,
        array $buttons,
        ?string $header = null,
        ?string $footer = null
    ): Response {
        $message = InteractiveMessage::buttons()->body($body)->to($to);

        if ($header) {
            $message->header($header);
        }

        if ($footer) {
            $message->footer($footer);
        }

        foreach ($buttons as $id => $title) {
            $message->addButton((string) $id, $title);
        }

        return $this->send($message);
    }

    /**
     * Send a list (convenience method).
     */
    public function sendList(
        string $to,
        string $body,
        string $buttonText,
        array $sections,
        ?string $header = null,
        ?string $footer = null
    ): Response {
        $message = InteractiveMessage::list()
            ->body($body)
            ->buttonText($buttonText)
            ->to($to);

        if ($header) {
            $message->header($header);
        }

        if ($footer) {
            $message->footer($footer);
        }

        foreach ($sections as $title => $rows) {
            $message->addSection($title, $rows);
        }

        return $this->send($message);
    }

    /**
     * Mark a message as read.
     */
    public function markAsRead(string $messageId): Response
    {
        $endpoint = "{$this->phoneNumberId}/messages";

        $response = $this->http->post($endpoint, [
            'messaging_product' => 'whatsapp',
            'status' => 'read',
            'message_id' => $messageId,
        ]);

        return Response::success($response);
    }

    /**
     * Upload media.
     */
    public function uploadMedia(string $filePath, string $mimeType): array
    {
        return $this->http->uploadMedia($this->phoneNumberId, $filePath, $mimeType);
    }

    /**
     * Get media URL.
     */
    public function getMediaUrl(string $mediaId): string
    {
        $response = $this->http->get($mediaId);

        return $response['url'] ?? '';
    }

    /**
     * Download media.
     */
    public function downloadMedia(string $mediaUrl): string
    {
        return $this->http->downloadMedia($mediaUrl);
    }

    /**
     * Delete media.
     */
    public function deleteMedia(string $mediaId): bool
    {
        $response = $this->http->delete($mediaId);

        return ($response['success'] ?? false) === true;
    }

    /**
     * Get the webhook handler.
     */
    public function webhook(): WebhookHandler
    {
        if (!$this->webhookHandler) {
            throw new \RuntimeException(
                'Webhook handler not configured. Please provide verify_token in the config.'
            );
        }

        return $this->webhookHandler;
    }

    /**
     * Get the template manager.
     */
    public function templates(): TemplateManager
    {
        if (!$this->templateManager) {
            if (!$this->businessAccountId) {
                throw new \RuntimeException(
                    'Template manager requires business_account_id in the config.'
                );
            }

            $this->templateManager = new TemplateManager(
                $this->http,
                $this->businessAccountId
            );
        }

        return $this->templateManager;
    }

    /**
     * Get the HTTP client.
     */
    public function getHttpClient(): HttpClient
    {
        return $this->http;
    }

    /**
     * Get the phone number ID.
     */
    public function getPhoneNumberId(): string
    {
        return $this->phoneNumberId;
    }

    /**
     * Get the business account ID.
     */
    public function getBusinessAccountId(): ?string
    {
        return $this->businessAccountId;
    }

    /**
     * Get configuration value.
     */
    public function getConfig(string $key, mixed $default = null): mixed
    {
        return $this->config[$key] ?? $default;
    }
}
