<?php

declare(strict_types=1);

namespace CloudApi\WhatsApp\Enums;

/**
 * WhatsApp message types.
 */
enum MessageType: string
{
    case TEXT = 'text';
    case IMAGE = 'image';
    case AUDIO = 'audio';
    case VIDEO = 'video';
    case DOCUMENT = 'document';
    case STICKER = 'sticker';
    case LOCATION = 'location';
    case CONTACTS = 'contacts';
    case INTERACTIVE = 'interactive';
    case TEMPLATE = 'template';
    case REACTION = 'reaction';

    /**
     * Check if this is a media type.
     */
    public function isMedia(): bool
    {
        return in_array($this, [
            self::IMAGE,
            self::AUDIO,
            self::VIDEO,
            self::DOCUMENT,
            self::STICKER,
        ]);
    }
}
