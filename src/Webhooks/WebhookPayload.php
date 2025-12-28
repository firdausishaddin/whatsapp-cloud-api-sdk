<?php

declare(strict_types=1);

namespace CloudApi\WhatsApp\Webhooks;

use CloudApi\WhatsApp\Enums\MessageStatus;
use CloudApi\WhatsApp\Enums\MessageType;
use CloudApi\WhatsApp\Enums\WebhookEvent;

/**
 * Represents a parsed webhook payload from WhatsApp.
 */
class WebhookPayload
{
    private array $rawPayload;
    private ?array $entry = null;
    private ?array $changes = null;
    private ?array $value = null;

    public function __construct(array $payload)
    {
        $this->rawPayload = $payload;
        $this->parse();
    }

    /**
     * Create from raw JSON string.
     */
    public static function fromJson(string $json): self
    {
        return new self(json_decode($json, true) ?? []);
    }

    /**
     * Parse the payload.
     */
    private function parse(): void
    {
        $this->entry = $this->rawPayload['entry'][0] ?? null;
        $this->changes = $this->entry['changes'][0] ?? null;
        $this->value = $this->changes['value'] ?? null;
    }

    /**
     * Get the raw payload.
     */
    public function getRawPayload(): array
    {
        return $this->rawPayload;
    }

    /**
     * Check if this is a valid WhatsApp webhook.
     */
    public function isValid(): bool
    {
        return ($this->rawPayload['object'] ?? null) === 'whatsapp_business_account'
            && $this->value !== null;
    }

    /**
     * Check if this payload contains a message.
     */
    public function hasMessage(): bool
    {
        return isset($this->value['messages']) && !empty($this->value['messages']);
    }

    /**
     * Check if this payload contains a status update.
     */
    public function hasStatus(): bool
    {
        return isset($this->value['statuses']) && !empty($this->value['statuses']);
    }

    /**
     * Get the event type.
     */
    public function getEventType(): WebhookEvent
    {
        if ($this->hasMessage()) {
            return WebhookEvent::MESSAGE_RECEIVED;
        }

        if ($this->hasStatus()) {
            $status = $this->getStatuses()[0] ?? [];
            $statusValue = $status['status'] ?? null;

            return match ($statusValue) {
                'sent' => WebhookEvent::MESSAGE_SENT,
                'delivered' => WebhookEvent::MESSAGE_DELIVERED,
                'read' => WebhookEvent::MESSAGE_READ,
                'failed' => WebhookEvent::MESSAGE_FAILED,
                default => WebhookEvent::STATUS_UPDATE,
            };
        }

        return WebhookEvent::UNKNOWN;
    }

    /**
     * Get the phone number ID.
     */
    public function getPhoneNumberId(): ?string
    {
        return $this->value['metadata']['phone_number_id'] ?? null;
    }

    /**
     * Get the display phone number.
     */
    public function getDisplayPhoneNumber(): ?string
    {
        return $this->value['metadata']['display_phone_number'] ?? null;
    }

    /**
     * Get all messages from the payload.
     */
    public function getMessages(): array
    {
        return $this->value['messages'] ?? [];
    }

    /**
     * Get the first message.
     */
    public function getMessage(): ?array
    {
        $messages = $this->getMessages();

        return $messages[0] ?? null;
    }

    /**
     * Get the message ID.
     */
    public function getMessageId(): ?string
    {
        return $this->getMessage()['id'] ?? null;
    }

    /**
     * Get the sender's phone number.
     */
    public function getFrom(): ?string
    {
        return $this->getMessage()['from'] ?? null;
    }

    /**
     * Get the message timestamp.
     */
    public function getTimestamp(): ?int
    {
        $timestamp = $this->getMessage()['timestamp'] ?? null;

        return $timestamp ? (int) $timestamp : null;
    }

    /**
     * Get the message type.
     */
    public function getMessageType(): ?MessageType
    {
        $type = $this->getMessage()['type'] ?? null;

        return $type ? MessageType::tryFrom($type) : null;
    }

    /**
     * Get the text message body.
     */
    public function getText(): ?string
    {
        return $this->getMessage()['text']['body'] ?? null;
    }

    /**
     * Get interactive response (button click or list selection).
     */
    public function getInteractiveResponse(): ?array
    {
        $message = $this->getMessage();

        if (isset($message['interactive'])) {
            $interactive = $message['interactive'];
            $type = $interactive['type'] ?? null;

            return match ($type) {
                'button_reply' => [
                    'type' => 'button',
                    'id' => $interactive['button_reply']['id'] ?? null,
                    'title' => $interactive['button_reply']['title'] ?? null,
                ],
                'list_reply' => [
                    'type' => 'list',
                    'id' => $interactive['list_reply']['id'] ?? null,
                    'title' => $interactive['list_reply']['title'] ?? null,
                    'description' => $interactive['list_reply']['description'] ?? null,
                ],
                default => null,
            };
        }

        return null;
    }

    /**
     * Get button response.
     */
    public function getButtonResponse(): ?array
    {
        $message = $this->getMessage();

        return $message['button'] ?? null;
    }

    /**
     * Get media info from the message.
     */
    public function getMedia(): ?array
    {
        $message = $this->getMessage();
        $type = $message['type'] ?? null;

        if (in_array($type, ['image', 'audio', 'video', 'document', 'sticker'])) {
            return $message[$type] ?? null;
        }

        return null;
    }

    /**
     * Get the media ID.
     */
    public function getMediaId(): ?string
    {
        return $this->getMedia()['id'] ?? null;
    }

    /**
     * Get the media MIME type.
     */
    public function getMediaMimeType(): ?string
    {
        return $this->getMedia()['mime_type'] ?? null;
    }

    /**
     * Get location from the message.
     */
    public function getLocation(): ?array
    {
        return $this->getMessage()['location'] ?? null;
    }

    /**
     * Get contacts from the message.
     */
    public function getContacts(): ?array
    {
        return $this->getMessage()['contacts'] ?? null;
    }

    /**
     * Get the contact info (from value.contacts).
     */
    public function getSenderContact(): ?array
    {
        $contacts = $this->value['contacts'] ?? [];

        return $contacts[0] ?? null;
    }

    /**
     * Get the sender's profile name.
     */
    public function getSenderName(): ?string
    {
        return $this->getSenderContact()['profile']['name'] ?? null;
    }

    /**
     * Get the sender's WhatsApp ID.
     */
    public function getSenderWaId(): ?string
    {
        return $this->getSenderContact()['wa_id'] ?? null;
    }

    /**
     * Get statuses from the payload.
     */
    public function getStatuses(): array
    {
        return $this->value['statuses'] ?? [];
    }

    /**
     * Get the first status.
     */
    public function getStatus(): ?array
    {
        $statuses = $this->getStatuses();

        return $statuses[0] ?? null;
    }

    /**
     * Get the status value.
     */
    public function getStatusValue(): ?MessageStatus
    {
        $status = $this->getStatus()['status'] ?? null;

        return $status ? MessageStatus::tryFrom($status) : null;
    }

    /**
     * Get the status message ID.
     */
    public function getStatusMessageId(): ?string
    {
        return $this->getStatus()['id'] ?? null;
    }

    /**
     * Get the status recipient ID.
     */
    public function getStatusRecipientId(): ?string
    {
        return $this->getStatus()['recipient_id'] ?? null;
    }

    /**
     * Get errors from the status.
     */
    public function getErrors(): array
    {
        $status = $this->getStatus();

        return $status['errors'] ?? [];
    }

    /**
     * Check if the message is a reply to another message.
     */
    public function isReply(): bool
    {
        return isset($this->getMessage()['context']);
    }

    /**
     * Get the context (replied message info).
     */
    public function getContext(): ?array
    {
        return $this->getMessage()['context'] ?? null;
    }

    /**
     * Get the replied message ID.
     */
    public function getRepliedMessageId(): ?string
    {
        return $this->getContext()['id'] ?? null;
    }

    /**
     * Check if this is a forwarded message.
     */
    public function isForwarded(): bool
    {
        return ($this->getContext()['forwarded'] ?? false) === true;
    }

    /**
     * Check if this message was frequently forwarded.
     */
    public function isFrequentlyForwarded(): bool
    {
        return ($this->getContext()['frequently_forwarded'] ?? false) === true;
    }

    /**
     * Convert to array.
     */
    public function toArray(): array
    {
        return [
            'event_type' => $this->getEventType()->value,
            'phone_number_id' => $this->getPhoneNumberId(),
            'message_id' => $this->getMessageId(),
            'from' => $this->getFrom(),
            'sender_name' => $this->getSenderName(),
            'timestamp' => $this->getTimestamp(),
            'message_type' => $this->getMessageType()?->value,
            'text' => $this->getText(),
            'has_message' => $this->hasMessage(),
            'has_status' => $this->hasStatus(),
        ];
    }
}
