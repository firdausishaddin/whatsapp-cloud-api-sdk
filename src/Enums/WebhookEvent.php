<?php

declare(strict_types=1);

namespace CloudApi\WhatsApp\Enums;

/**
 * WhatsApp webhook event types.
 */
enum WebhookEvent: string
{
    // Message events
    case MESSAGE_RECEIVED = 'message.received';
    case MESSAGE_SENT = 'message.sent';
    case MESSAGE_DELIVERED = 'message.delivered';
    case MESSAGE_READ = 'message.read';
    case MESSAGE_FAILED = 'message.failed';

    // Status events
    case STATUS_UPDATE = 'status.update';

    // Button/Interactive events
    case BUTTON_CLICKED = 'button.clicked';
    case LIST_REPLY = 'list.reply';

    // Other events
    case UNKNOWN = 'unknown';

    /**
     * Get human-readable label.
     */
    public function label(): string
    {
        return match ($this) {
            self::MESSAGE_RECEIVED => 'Message Received',
            self::MESSAGE_SENT => 'Message Sent',
            self::MESSAGE_DELIVERED => 'Message Delivered',
            self::MESSAGE_READ => 'Message Read',
            self::MESSAGE_FAILED => 'Message Failed',
            self::STATUS_UPDATE => 'Status Update',
            self::BUTTON_CLICKED => 'Button Clicked',
            self::LIST_REPLY => 'List Reply',
            self::UNKNOWN => 'Unknown',
        };
    }
}
