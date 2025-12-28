<?php

declare(strict_types=1);

namespace CloudApi\WhatsApp\Messages;

use CloudApi\WhatsApp\Enums\MessageType;

/**
 * A reaction message (emoji reaction to a message).
 */
class ReactionMessage extends Message
{
    private string $messageId;
    private string $emoji;

    public function __construct(string $messageId = '', string $emoji = '')
    {
        $this->messageId = $messageId;
        $this->emoji = $emoji;
    }

    /**
     * Create a new reaction.
     */
    public static function create(string $messageId, string $emoji): self
    {
        return new self($messageId, $emoji);
    }

    /**
     * React to a message.
     */
    public function reactTo(string $messageId): self
    {
        $this->messageId = $messageId;

        return $this;
    }

    /**
     * Set the emoji.
     */
    public function emoji(string $emoji): self
    {
        $this->emoji = $emoji;

        return $this;
    }

    /**
     * Remove the reaction.
     */
    public function remove(): self
    {
        $this->emoji = '';

        return $this;
    }

    /**
     * {@inheritdoc}
     */
    public function getType(): string
    {
        return MessageType::REACTION->value;
    }

    /**
     * {@inheritdoc}
     */
    protected function getPayload(): array
    {
        return [
            'message_id' => $this->messageId,
            'emoji' => $this->emoji,
        ];
    }
}
