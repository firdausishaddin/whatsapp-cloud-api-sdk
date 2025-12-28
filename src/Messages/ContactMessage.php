<?php

declare(strict_types=1);

namespace CloudApi\WhatsApp\Messages;

use CloudApi\WhatsApp\Enums\MessageType;

/**
 * A contact card message.
 */
class ContactMessage extends Message
{
    private array $contacts = [];

    /**
     * Create a new contact message.
     */
    public static function create(): self
    {
        return new self();
    }

    /**
     * Add a contact to the message.
     */
    public function addContact(array $contact): self
    {
        $formattedContact = [];

        // Name (required)
        $formattedContact['name'] = [
            'formatted_name' => $contact['name'] ?? $contact['formatted_name'] ?? '',
            'first_name' => $contact['first_name'] ?? null,
            'last_name' => $contact['last_name'] ?? null,
            'middle_name' => $contact['middle_name'] ?? null,
            'suffix' => $contact['suffix'] ?? null,
            'prefix' => $contact['prefix'] ?? null,
        ];

        // Filter out null values from name
        $formattedContact['name'] = array_filter($formattedContact['name']);

        // Phones
        if (isset($contact['phones'])) {
            $formattedContact['phones'] = array_map(function ($phone) {
                if (is_string($phone)) {
                    return ['phone' => $phone, 'type' => 'CELL'];
                }

                return [
                    'phone' => $phone['phone'] ?? $phone['number'] ?? '',
                    'type' => strtoupper($phone['type'] ?? 'CELL'),
                    'wa_id' => $phone['wa_id'] ?? null,
                ];
            }, $contact['phones']);
        }

        // Emails
        if (isset($contact['emails'])) {
            $formattedContact['emails'] = array_map(function ($email) {
                if (is_string($email)) {
                    return ['email' => $email, 'type' => 'WORK'];
                }

                return [
                    'email' => $email['email'] ?? '',
                    'type' => strtoupper($email['type'] ?? 'WORK'),
                ];
            }, $contact['emails']);
        }

        // URLs
        if (isset($contact['urls'])) {
            $formattedContact['urls'] = array_map(function ($url) {
                if (is_string($url)) {
                    return ['url' => $url, 'type' => 'WORK'];
                }

                return [
                    'url' => $url['url'] ?? '',
                    'type' => strtoupper($url['type'] ?? 'WORK'),
                ];
            }, $contact['urls']);
        }

        // Addresses
        if (isset($contact['addresses'])) {
            $formattedContact['addresses'] = array_map(function ($address) {
                return [
                    'street' => $address['street'] ?? null,
                    'city' => $address['city'] ?? null,
                    'state' => $address['state'] ?? null,
                    'zip' => $address['zip'] ?? $address['postal_code'] ?? null,
                    'country' => $address['country'] ?? null,
                    'country_code' => $address['country_code'] ?? null,
                    'type' => strtoupper($address['type'] ?? 'HOME'),
                ];
            }, $contact['addresses']);
        }

        // Organization
        if (isset($contact['org']) || isset($contact['organization'])) {
            $org = $contact['org'] ?? $contact['organization'];
            $formattedContact['org'] = [
                'company' => $org['company'] ?? $org['name'] ?? null,
                'department' => $org['department'] ?? null,
                'title' => $org['title'] ?? null,
            ];
        }

        // Birthday
        if (isset($contact['birthday'])) {
            $formattedContact['birthday'] = $contact['birthday'];
        }

        $this->contacts[] = $formattedContact;

        return $this;
    }

    /**
     * Add a simple contact with just name and phone.
     */
    public function addSimpleContact(string $name, string $phone): self
    {
        return $this->addContact([
            'name' => $name,
            'phones' => [$phone],
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function getType(): string
    {
        return MessageType::CONTACTS->value;
    }

    /**
     * {@inheritdoc}
     */
    protected function getPayload(): array
    {
        return $this->contacts;
    }

    /**
     * {@inheritdoc}
     */
    public function toArray(): array
    {
        return [
            'messaging_product' => 'whatsapp',
            'recipient_type' => 'individual',
            'to' => $this->to,
            'type' => $this->getType(),
            'contacts' => $this->getPayload(),
        ];
    }
}
