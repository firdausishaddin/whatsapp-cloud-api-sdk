<?php

declare(strict_types=1);

namespace CloudApi\WhatsApp\Messages;

use CloudApi\WhatsApp\Enums\InteractiveType;
use CloudApi\WhatsApp\Enums\MessageType;

/**
 * An interactive message (buttons, lists, etc.).
 */
class InteractiveMessage extends Message
{
    private InteractiveType $interactiveType;
    private ?string $headerText = null;
    private ?array $headerMedia = null;
    private string $bodyText = '';
    private ?string $footerText = null;
    private array $buttons = [];
    private array $sections = [];
    private ?string $buttonText = null;
    private ?array $action = null;

    public function __construct(InteractiveType $type = InteractiveType::BUTTON)
    {
        $this->interactiveType = $type;
    }

    /**
     * Create a button message.
     */
    public static function buttons(): self
    {
        return new self(InteractiveType::BUTTON);
    }

    /**
     * Create a list message.
     */
    public static function list(): self
    {
        return new self(InteractiveType::LIST);
    }

    /**
     * Create a CTA URL button message.
     */
    public static function ctaUrl(): self
    {
        return new self(InteractiveType::CTA_URL);
    }

    /**
     * Create a location request message.
     */
    public static function locationRequest(): self
    {
        return new self(InteractiveType::LOCATION_REQUEST);
    }

    /**
     * Set the header text.
     */
    public function header(string $text): self
    {
        $this->headerText = $text;
        $this->headerMedia = null;

        return $this;
    }

    /**
     * Set the header image.
     */
    public function headerImage(string $url): self
    {
        $this->headerMedia = [
            'type' => 'image',
            'image' => ['link' => $url],
        ];
        $this->headerText = null;

        return $this;
    }

    /**
     * Set the header video.
     */
    public function headerVideo(string $url): self
    {
        $this->headerMedia = [
            'type' => 'video',
            'video' => ['link' => $url],
        ];
        $this->headerText = null;

        return $this;
    }

    /**
     * Set the header document.
     */
    public function headerDocument(string $url, ?string $filename = null): self
    {
        $document = ['link' => $url];
        if ($filename) {
            $document['filename'] = $filename;
        }

        $this->headerMedia = [
            'type' => 'document',
            'document' => $document,
        ];
        $this->headerText = null;

        return $this;
    }

    /**
     * Set the body text.
     */
    public function body(string $text): self
    {
        $this->bodyText = $text;

        return $this;
    }

    /**
     * Set the footer text.
     */
    public function footer(string $text): self
    {
        $this->footerText = $text;

        return $this;
    }

    /**
     * Add a reply button (max 3 buttons).
     */
    public function addButton(string $id, string $title): self
    {
        if (count($this->buttons) < 3) {
            $this->buttons[] = [
                'type' => 'reply',
                'reply' => [
                    'id' => $id,
                    'title' => substr($title, 0, 20), // Max 20 characters
                ],
            ];
        }

        return $this;
    }

    /**
     * Set the list button text.
     */
    public function buttonText(string $text): self
    {
        $this->buttonText = substr($text, 0, 20);

        return $this;
    }

    /**
     * Add a section to the list.
     */
    public function addSection(string $title, array $rows): self
    {
        $this->sections[] = [
            'title' => substr($title, 0, 24),
            'rows' => array_map(function ($row) {
                return [
                    'id' => $row['id'],
                    'title' => substr($row['title'], 0, 24),
                    'description' => isset($row['description']) ? substr($row['description'], 0, 72) : null,
                ];
            }, $rows),
        ];

        return $this;
    }

    /**
     * Set the CTA URL button.
     */
    public function ctaButton(string $displayText, string $url): self
    {
        $this->action = [
            'name' => 'cta_url',
            'parameters' => [
                'display_text' => $displayText,
                'url' => $url,
            ],
        ];

        return $this;
    }

    /**
     * {@inheritdoc}
     */
    public function getType(): string
    {
        return MessageType::INTERACTIVE->value;
    }

    /**
     * {@inheritdoc}
     */
    protected function getPayload(): array
    {
        $payload = [
            'type' => $this->interactiveType->value,
        ];

        // Header
        if ($this->headerMedia) {
            $payload['header'] = $this->headerMedia;
        } elseif ($this->headerText) {
            $payload['header'] = [
                'type' => 'text',
                'text' => $this->headerText,
            ];
        }

        // Body
        $payload['body'] = [
            'text' => $this->bodyText,
        ];

        // Footer
        if ($this->footerText) {
            $payload['footer'] = [
                'text' => $this->footerText,
            ];
        }

        // Action based on type
        switch ($this->interactiveType) {
            case InteractiveType::BUTTON:
                $payload['action'] = [
                    'buttons' => $this->buttons,
                ];
                break;

            case InteractiveType::LIST:
                $payload['action'] = [
                    'button' => $this->buttonText ?? 'Select',
                    'sections' => $this->sections,
                ];
                break;

            case InteractiveType::CTA_URL:
                if ($this->action) {
                    $payload['action'] = $this->action;
                }
                break;

            case InteractiveType::LOCATION_REQUEST:
                $payload['action'] = [
                    'name' => 'send_location',
                ];
                break;
        }

        return $payload;
    }
}
