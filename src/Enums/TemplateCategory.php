<?php

declare(strict_types=1);

namespace CloudApi\WhatsApp\Enums;

/**
 * WhatsApp template categories.
 */
enum TemplateCategory: string
{
    case AUTHENTICATION = 'AUTHENTICATION';
    case MARKETING = 'MARKETING';
    case UTILITY = 'UTILITY';

    /**
     * Get human-readable label.
     */
    public function label(): string
    {
        return match ($this) {
            self::AUTHENTICATION => 'Authentication',
            self::MARKETING => 'Marketing',
            self::UTILITY => 'Utility',
        };
    }

    /**
     * Get description.
     */
    public function description(): string
    {
        return match ($this) {
            self::AUTHENTICATION => 'One-time passcodes for account authentication',
            self::MARKETING => 'Promotional content, offers, and product updates',
            self::UTILITY => 'Transaction updates, order confirmations, and account alerts',
        };
    }
}
