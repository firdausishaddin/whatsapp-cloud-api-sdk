<?php

declare(strict_types=1);

namespace CloudApi\WhatsApp\Templates;

use CloudApi\WhatsApp\Enums\TemplateCategory;
use CloudApi\WhatsApp\Http\HttpClient;

/**
 * Manages WhatsApp message templates.
 */
class TemplateManager
{
    private HttpClient $http;
    private string $businessAccountId;

    public function __construct(HttpClient $http, string $businessAccountId)
    {
        $this->http = $http;
        $this->businessAccountId = $businessAccountId;
    }

    /**
     * Get all templates.
     */
    public function all(array $options = []): array
    {
        $query = array_filter([
            'limit' => $options['limit'] ?? 100,
            'status' => $options['status'] ?? null,
            'name' => $options['name'] ?? null,
        ]);

        $response = $this->http->get(
            "{$this->businessAccountId}/message_templates",
            $query
        );

        return $response['data'] ?? [];
    }

    /**
     * Get a specific template by name.
     */
    public function get(string $name): ?array
    {
        $templates = $this->all(['name' => $name]);

        return $templates[0] ?? null;
    }

    /**
     * Create a new template.
     */
    public function create(array $template): array
    {
        return $this->http->post(
            "{$this->businessAccountId}/message_templates",
            $template
        );
    }

    /**
     * Create a simple text template.
     */
    public function createTextTemplate(
        string $name,
        TemplateCategory $category,
        string $language,
        string $bodyText,
        ?string $headerText = null,
        ?string $footerText = null
    ): array {
        $components = [];

        if ($headerText) {
            $components[] = [
                'type' => 'HEADER',
                'format' => 'TEXT',
                'text' => $headerText,
            ];
        }

        $components[] = [
            'type' => 'BODY',
            'text' => $bodyText,
        ];

        if ($footerText) {
            $components[] = [
                'type' => 'FOOTER',
                'text' => $footerText,
            ];
        }

        return $this->create([
            'name' => $name,
            'category' => $category->value,
            'language' => $language,
            'components' => $components,
        ]);
    }

    /**
     * Create a template with media header.
     */
    public function createMediaTemplate(
        string $name,
        TemplateCategory $category,
        string $language,
        string $headerType,
        string $bodyText,
        ?string $footerText = null,
        ?array $buttons = null
    ): array {
        $components = [
            [
                'type' => 'HEADER',
                'format' => strtoupper($headerType), // IMAGE, VIDEO, DOCUMENT
            ],
            [
                'type' => 'BODY',
                'text' => $bodyText,
            ],
        ];

        if ($footerText) {
            $components[] = [
                'type' => 'FOOTER',
                'text' => $footerText,
            ];
        }

        if ($buttons) {
            $components[] = [
                'type' => 'BUTTONS',
                'buttons' => $buttons,
            ];
        }

        return $this->create([
            'name' => $name,
            'category' => $category->value,
            'language' => $language,
            'components' => $components,
        ]);
    }

    /**
     * Create an authentication (OTP) template.
     */
    public function createOtpTemplate(
        string $name,
        string $language,
        int $codeExpirationMinutes = 10
    ): array {
        return $this->create([
            'name' => $name,
            'category' => TemplateCategory::AUTHENTICATION->value,
            'language' => $language,
            'components' => [
                [
                    'type' => 'BODY',
                    'add_security_recommendation' => true,
                ],
                [
                    'type' => 'FOOTER',
                    'code_expiration_minutes' => $codeExpirationMinutes,
                ],
                [
                    'type' => 'BUTTONS',
                    'buttons' => [
                        [
                            'type' => 'OTP',
                            'otp_type' => 'COPY_CODE',
                        ],
                    ],
                ],
            ],
        ]);
    }

    /**
     * Delete a template.
     */
    public function delete(string $name): bool
    {
        $response = $this->http->delete(
            "{$this->businessAccountId}/message_templates",
            ['name' => $name]
        );

        return ($response['success'] ?? false) === true;
    }

    /**
     * Get template namespace.
     */
    public function getNamespace(): string
    {
        $response = $this->http->get("{$this->businessAccountId}");

        return $response['message_template_namespace'] ?? '';
    }
}
