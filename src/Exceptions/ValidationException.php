<?php

declare(strict_types=1);

namespace CloudApi\WhatsApp\Exceptions;

/**
 * Exception thrown when validation fails.
 */
class ValidationException extends WhatsAppException
{
    protected array $errors = [];

    public static function withErrors(array $errors): self
    {
        $exception = new self(
            'Validation failed: ' . implode(', ', array_map(
                fn($field, $messages) => "{$field}: " . implode(', ', (array) $messages),
                array_keys($errors),
                array_values($errors)
            )),
            422
        );

        $exception->errors = $errors;

        return $exception;
    }

    public static function requiredField(string $field): self
    {
        return self::withErrors([
            $field => ["The {$field} field is required."],
        ]);
    }

    public static function invalidField(string $field, string $message): self
    {
        return self::withErrors([
            $field => [$message],
        ]);
    }

    public static function invalidPhoneNumber(string $phoneNumber): self
    {
        return self::withErrors([
            'phone_number' => [
                "The phone number '{$phoneNumber}' is invalid. It must be in E.164 format (e.g., +60123456789).",
            ],
        ]);
    }

    public static function templateNotFound(string $templateName): self
    {
        return new self(
            "Template '{$templateName}' not found or not approved.",
            404,
            null,
            ['template_name' => $templateName]
        );
    }

    public static function invalidMediaType(string $type, array $allowedTypes): self
    {
        return self::withErrors([
            'media_type' => [
                "The media type '{$type}' is not supported. Allowed types: " . implode(', ', $allowedTypes),
            ],
        ]);
    }

    public function getErrors(): array
    {
        return $this->errors;
    }
}
