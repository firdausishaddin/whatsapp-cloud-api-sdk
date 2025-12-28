<?php

declare(strict_types=1);

namespace CloudApi\WhatsApp\Enums;

/**
 * WhatsApp interactive message types.
 */
enum InteractiveType: string
{
    case BUTTON = 'button';
    case LIST = 'list';
    case PRODUCT = 'product';
    case PRODUCT_LIST = 'product_list';
    case CTA_URL = 'cta_url';
    case FLOW = 'flow';
    case LOCATION_REQUEST = 'location_request_message';

    /**
     * Get human-readable label.
     */
    public function label(): string
    {
        return match ($this) {
            self::BUTTON => 'Button',
            self::LIST => 'List',
            self::PRODUCT => 'Product',
            self::PRODUCT_LIST => 'Product List',
            self::CTA_URL => 'Call to Action URL',
            self::FLOW => 'Flow',
            self::LOCATION_REQUEST => 'Location Request',
        };
    }
}
