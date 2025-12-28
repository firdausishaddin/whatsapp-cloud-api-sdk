<?php

declare(strict_types=1);

namespace CloudApi\WhatsApp\Messages;

use CloudApi\WhatsApp\Enums\MessageType;

/**
 * A template message (for notifications, marketing, etc.).
 */
class TemplateMessage extends Message
{
    private string $name;
    private string $language;
    private array $headerParameters = [];
    private array $bodyParameters = [];
    private array $buttonParameters = [];
    private ?array $headerMedia = null;

    public function __construct(string $name = '', string $language = 'en')
    {
        $this->name = $name;
        $this->language = $language;
    }

    /**
     * Create a new template message.
     */
    public static function create(string $name, string $language = 'en'): self
    {
        return new self($name, $language);
    }

    /**
     * Set the template name.
     */
    public function name(string $name): self
    {
        $this->name = $name;

        return $this;
    }

    /**
     * Set the template language.
     */
    public function language(string $language): self
    {
        $this->language = $language;

        return $this;
    }

    /**
     * Set header text parameters.
     */
    public function headerText(string ...$parameters): self
    {
        $this->headerParameters = array_map(
            fn($value) => ['type' => 'text', 'text' => $value],
            $parameters
        );

        return $this;
    }

    /**
     * Set header image.
     */
    public function headerImage(string $imageUrl): self
    {
        $this->headerMedia = [
            'type' => 'image',
            'image' => ['link' => $imageUrl],
        ];

        return $this;
    }

    /**
     * Set header document.
     */
    public function headerDocument(string $documentUrl, ?string $filename = null): self
    {
        $document = ['link' => $documentUrl];
        if ($filename) {
            $document['filename'] = $filename;
        }

        $this->headerMedia = [
            'type' => 'document',
            'document' => $document,
        ];

        return $this;
    }

    /**
     * Set header video.
     */
    public function headerVideo(string $videoUrl): self
    {
        $this->headerMedia = [
            'type' => 'video',
            'video' => ['link' => $videoUrl],
        ];

        return $this;
    }

    /**
     * Set body parameters.
     */
    public function body(string ...$parameters): self
    {
        $this->bodyParameters = array_map(
            fn($value) => ['type' => 'text', 'text' => $value],
            $parameters
        );

        return $this;
    }

    /**
     * Add body parameter with specific type.
     */
    public function addBodyParameter(string $type, mixed $value): self
    {
        $this->bodyParameters[] = match ($type) {
            'currency' => [
                'type' => 'currency',
                'currency' => $value,
            ],
            'date_time' => [
                'type' => 'date_time',
                'date_time' => $value,
            ],
            default => [
                'type' => 'text',
                'text' => (string) $value,
            ],
        };

        return $this;
    }

    /**
     * Set button parameters.
     */
    public function buttons(array $buttons): self
    {
        $this->buttonParameters = $buttons;

        return $this;
    }

    /**
     * Add a quick reply button payload.
     */
    public function addQuickReplyButton(int $index, string $payload): self
    {
        $this->buttonParameters[] = [
            'type' => 'button',
            'sub_type' => 'quick_reply',
            'index' => $index,
            'parameters' => [
                ['type' => 'payload', 'payload' => $payload],
            ],
        ];

        return $this;
    }

    /**
     * Add a URL button with dynamic suffix.
     */
    public function addUrlButton(int $index, string $urlSuffix): self
    {
        $this->buttonParameters[] = [
            'type' => 'button',
            'sub_type' => 'url',
            'index' => $index,
            'parameters' => [
                ['type' => 'text', 'text' => $urlSuffix],
            ],
        ];

        return $this;
    }

    /**
     * {@inheritdoc}
     */
    public function getType(): string
    {
        return MessageType::TEMPLATE->value;
    }

    /**
     * {@inheritdoc}
     */
    protected function getPayload(): array
    {
        $components = [];

        // Header component
        if ($this->headerMedia) {
            $components[] = [
                'type' => 'header',
                'parameters' => [$this->headerMedia],
            ];
        } elseif (!empty($this->headerParameters)) {
            $components[] = [
                'type' => 'header',
                'parameters' => $this->headerParameters,
            ];
        }

        // Body component
        if (!empty($this->bodyParameters)) {
            $components[] = [
                'type' => 'body',
                'parameters' => $this->bodyParameters,
            ];
        }

        // Button components
        foreach ($this->buttonParameters as $button) {
            $components[] = $button;
        }

        $payload = [
            'name' => $this->name,
            'language' => [
                'code' => $this->language,
            ],
        ];

        if (!empty($components)) {
            $payload['components'] = $components;
        }

        return $payload;
    }
}
