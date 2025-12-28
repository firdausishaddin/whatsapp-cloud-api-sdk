<?php

declare(strict_types=1);

namespace CloudApi\WhatsApp\Exceptions;

use Exception;
use Throwable;

/**
 * Base exception for all WhatsApp SDK exceptions.
 */
class WhatsAppException extends Exception
{
    protected array $context = [];

    public function __construct(
        string $message = '',
        int $code = 0,
        ?Throwable $previous = null,
        array $context = []
    ) {
        parent::__construct($message, $code, $previous);
        $this->context = $context;
    }

    /**
     * Get additional context for the exception.
     */
    public function getContext(): array
    {
        return $this->context;
    }

    /**
     * Add context to the exception.
     */
    public function withContext(array $context): self
    {
        $this->context = array_merge($this->context, $context);

        return $this;
    }
}
