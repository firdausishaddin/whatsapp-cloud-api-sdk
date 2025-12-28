<?php

declare(strict_types=1);

namespace CloudApi\WhatsApp\Exceptions;

/**
 * Exception thrown when authentication fails.
 */
class AuthenticationException extends WhatsAppException
{
    public static function invalidToken(): self
    {
        return new self(
            'Invalid or expired access token. Please check your WhatsApp Cloud API credentials.',
            401
        );
    }

    public static function missingToken(): self
    {
        return new self(
            'Access token is required. Please configure your WhatsApp Cloud API access token.',
            401
        );
    }

    public static function invalidPhoneNumberId(): self
    {
        return new self(
            'Invalid phone number ID. Please check your WhatsApp Business phone number configuration.',
            401
        );
    }
}
