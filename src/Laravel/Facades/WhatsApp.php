<?php

declare(strict_types=1);

namespace CloudApi\WhatsApp\Laravel\Facades;

use Illuminate\Support\Facades\Facade;
use CloudApi\WhatsApp\Contracts\MessageInterface;
use CloudApi\WhatsApp\Http\Response;
use CloudApi\WhatsApp\Templates\TemplateManager;
use CloudApi\WhatsApp\Webhooks\WebhookHandler;

/**
 * @method static Response send(MessageInterface $message)
 * @method static Response sendText(string $to, string $message, bool $previewUrl = false)
 * @method static Response sendTemplate(string $to, string $templateName, string $language = 'en', array $bodyParams = [], ?array $headerParams = null)
 * @method static Response sendImage(string $to, string $url, ?string $caption = null)
 * @method static Response sendDocument(string $to, string $url, ?string $filename = null, ?string $caption = null)
 * @method static Response sendVideo(string $to, string $url, ?string $caption = null)
 * @method static Response sendAudio(string $to, string $url)
 * @method static Response sendLocation(string $to, float $latitude, float $longitude, ?string $name = null, ?string $address = null)
 * @method static Response sendButtons(string $to, string $body, array $buttons, ?string $header = null, ?string $footer = null)
 * @method static Response sendList(string $to, string $body, string $buttonText, array $sections, ?string $header = null, ?string $footer = null)
 * @method static Response markAsRead(string $messageId)
 * @method static array uploadMedia(string $filePath, string $mimeType)
 * @method static string getMediaUrl(string $mediaId)
 * @method static string downloadMedia(string $mediaUrl)
 * @method static bool deleteMedia(string $mediaId)
 * @method static WebhookHandler webhook()
 * @method static TemplateManager templates()
 *
 * @see \CloudApi\WhatsApp\WhatsApp
 */
class WhatsApp extends Facade
{
    /**
     * Get the registered name of the component.
     */
    protected static function getFacadeAccessor(): string
    {
        return \CloudApi\WhatsApp\WhatsApp::class;
    }
}
