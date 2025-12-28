<?php

declare(strict_types=1);

namespace CloudApi\WhatsApp\Exceptions;

/**
 * Exception thrown when the WhatsApp API returns an error.
 */
class ApiException extends WhatsAppException
{
    protected ?string $errorCode = null;
    protected ?string $errorSubcode = null;
    protected ?string $fbTraceId = null;

    public static function fromResponse(array $response, int $statusCode = 400): self
    {
        $error = $response['error'] ?? [];

        $message = $error['message'] ?? 'Unknown API error';
        $code = $error['code'] ?? $statusCode;

        $exception = new self($message, (int) $code, null, [
            'response' => $response,
            'status_code' => $statusCode,
        ]);

        $exception->errorCode = isset($error['code']) ? (string) $error['code'] : null;
        $exception->errorSubcode = isset($error['error_subcode']) ? (string) $error['error_subcode'] : null;
        $exception->fbTraceId = $error['fbtrace_id'] ?? null;

        return $exception;
    }

    public static function rateLimitExceeded(): self
    {
        return new self(
            'Rate limit exceeded. Please wait before making more requests.',
            429
        );
    }

    public static function serverError(): self
    {
        return new self(
            'WhatsApp API server error. Please try again later.',
            500
        );
    }

    public static function invalidPhoneNumber(string $phoneNumber): self
    {
        return new self(
            "Invalid phone number format: {$phoneNumber}. Phone numbers must be in E.164 format.",
            400,
            null,
            ['phone_number' => $phoneNumber]
        );
    }

    public function getErrorCode(): ?string
    {
        return $this->errorCode;
    }

    public function getErrorSubcode(): ?string
    {
        return $this->errorSubcode;
    }

    public function getFbTraceId(): ?string
    {
        return $this->fbTraceId;
    }

    /**
     * Check if this is a rate limit error.
     */
    public function isRateLimitError(): bool
    {
        return $this->getCode() === 429 || $this->errorCode === '80007';
    }

    /**
     * Check if this is a temporary error that can be retried.
     */
    public function isRetryable(): bool
    {
        return $this->isRateLimitError() || $this->getCode() >= 500;
    }
}
