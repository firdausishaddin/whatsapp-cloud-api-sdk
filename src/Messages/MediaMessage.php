<?php

declare(strict_types=1);

namespace CloudApi\WhatsApp\Messages;

use CloudApi\WhatsApp\Enums\MessageType;
use CloudApi\WhatsApp\Exceptions\ValidationException;

/**
 * A media message (image, video, audio, document, sticker).
 */
class MediaMessage extends Message
{
    private MessageType $mediaType;
    private ?string $mediaId = null;
    private ?string $mediaUrl = null;
    private ?string $caption = null;
    private ?string $filename = null;

    private const SUPPORTED_TYPES = [
        MessageType::IMAGE,
        MessageType::VIDEO,
        MessageType::AUDIO,
        MessageType::DOCUMENT,
        MessageType::STICKER,
    ];

    public function __construct(MessageType $type = MessageType::IMAGE)
    {
        if (!in_array($type, self::SUPPORTED_TYPES)) {
            throw ValidationException::invalidMediaType(
                $type->value,
                array_map(fn($t) => $t->value, self::SUPPORTED_TYPES)
            );
        }

        $this->mediaType = $type;
    }

    /**
     * Create an image message.
     */
    public static function image(): self
    {
        return new self(MessageType::IMAGE);
    }

    /**
     * Create a video message.
     */
    public static function video(): self
    {
        return new self(MessageType::VIDEO);
    }

    /**
     * Create an audio message.
     */
    public static function audio(): self
    {
        return new self(MessageType::AUDIO);
    }

    /**
     * Create a document message.
     */
    public static function document(): self
    {
        return new self(MessageType::DOCUMENT);
    }

    /**
     * Create a sticker message.
     */
    public static function sticker(): self
    {
        return new self(MessageType::STICKER);
    }

    /**
     * Set the media ID (from uploaded media).
     */
    public function id(string $mediaId): self
    {
        $this->mediaId = $mediaId;
        $this->mediaUrl = null;

        return $this;
    }

    /**
     * Set the media URL.
     */
    public function url(string $url): self
    {
        $this->mediaUrl = $url;
        $this->mediaId = null;

        return $this;
    }

    /**
     * Alias for url().
     */
    public function link(string $url): self
    {
        return $this->url($url);
    }

    /**
     * Set the caption (not available for audio/sticker).
     */
    public function caption(string $caption): self
    {
        if (!in_array($this->mediaType, [MessageType::AUDIO, MessageType::STICKER])) {
            $this->caption = $caption;
        }

        return $this;
    }

    /**
     * Set the filename (only for documents).
     */
    public function filename(string $filename): self
    {
        if ($this->mediaType === MessageType::DOCUMENT) {
            $this->filename = $filename;
        }

        return $this;
    }

    /**
     * {@inheritdoc}
     */
    public function getType(): string
    {
        return $this->mediaType->value;
    }

    /**
     * {@inheritdoc}
     */
    protected function getPayload(): array
    {
        $payload = [];

        if ($this->mediaId) {
            $payload['id'] = $this->mediaId;
        } elseif ($this->mediaUrl) {
            $payload['link'] = $this->mediaUrl;
        }

        if ($this->caption && !in_array($this->mediaType, [MessageType::AUDIO, MessageType::STICKER])) {
            $payload['caption'] = $this->caption;
        }

        if ($this->filename && $this->mediaType === MessageType::DOCUMENT) {
            $payload['filename'] = $this->filename;
        }

        return $payload;
    }
}
