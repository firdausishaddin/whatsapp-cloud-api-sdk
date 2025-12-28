<?php

declare(strict_types=1);

namespace CloudApi\WhatsApp\Tests\Unit\Webhooks;

use PHPUnit\Framework\TestCase;
use CloudApi\WhatsApp\Enums\MessageStatus;
use CloudApi\WhatsApp\Enums\MessageType;
use CloudApi\WhatsApp\Enums\WebhookEvent;
use CloudApi\WhatsApp\Webhooks\WebhookPayload;

class WebhookPayloadTest extends TestCase
{
    public function test_can_parse_text_message(): void
    {
        $json = $this->getTextMessagePayload();
        $payload = WebhookPayload::fromJson($json);

        $this->assertTrue($payload->isValid());
        $this->assertTrue($payload->hasMessage());
        $this->assertFalse($payload->hasStatus());
        $this->assertSame(WebhookEvent::MESSAGE_RECEIVED, $payload->getEventType());
        $this->assertSame('60123456789', $payload->getFrom());
        $this->assertSame('wamid.xxx', $payload->getMessageId());
        $this->assertSame('Hello there!', $payload->getText());
        $this->assertSame('John Doe', $payload->getSenderName());
        $this->assertSame(MessageType::TEXT, $payload->getMessageType());
    }

    public function test_can_parse_status_update(): void
    {
        $json = $this->getStatusUpdatePayload();
        $payload = WebhookPayload::fromJson($json);

        $this->assertTrue($payload->isValid());
        $this->assertFalse($payload->hasMessage());
        $this->assertTrue($payload->hasStatus());
        $this->assertSame(WebhookEvent::MESSAGE_DELIVERED, $payload->getEventType());
        $this->assertSame('wamid.xxx', $payload->getStatusMessageId());
        $this->assertSame('60123456789', $payload->getStatusRecipientId());
        $this->assertSame(MessageStatus::DELIVERED, $payload->getStatusValue());
    }

    public function test_can_parse_button_response(): void
    {
        $json = $this->getButtonResponsePayload();
        $payload = WebhookPayload::fromJson($json);

        $this->assertTrue($payload->hasMessage());
        $response = $payload->getInteractiveResponse();

        $this->assertNotNull($response);
        $this->assertSame('button', $response['type']);
        $this->assertSame('btn_yes', $response['id']);
        $this->assertSame('Yes', $response['title']);
    }

    public function test_can_parse_list_reply(): void
    {
        $json = $this->getListReplyPayload();
        $payload = WebhookPayload::fromJson($json);

        $response = $payload->getInteractiveResponse();

        $this->assertNotNull($response);
        $this->assertSame('list', $response['type']);
        $this->assertSame('item_1', $response['id']);
    }

    public function test_can_detect_reply(): void
    {
        $json = $this->getReplyMessagePayload();
        $payload = WebhookPayload::fromJson($json);

        $this->assertTrue($payload->isReply());
        $this->assertSame('wamid.original', $payload->getRepliedMessageId());
    }

    public function test_can_parse_media_message(): void
    {
        $json = $this->getImageMessagePayload();
        $payload = WebhookPayload::fromJson($json);

        $this->assertSame(MessageType::IMAGE, $payload->getMessageType());
        $media = $payload->getMedia();

        $this->assertNotNull($media);
        $this->assertSame('media123', $media['id']);
        $this->assertSame('image/jpeg', $media['mime_type']);
    }

    public function test_invalid_payload(): void
    {
        $payload = WebhookPayload::fromJson('{}');

        $this->assertFalse($payload->isValid());
        $this->assertSame(WebhookEvent::UNKNOWN, $payload->getEventType());
    }

    private function getTextMessagePayload(): string
    {
        return json_encode([
            'object' => 'whatsapp_business_account',
            'entry' => [[
                'id' => '123',
                'changes' => [[
                    'value' => [
                        'messaging_product' => 'whatsapp',
                        'metadata' => [
                            'display_phone_number' => '15551234567',
                            'phone_number_id' => 'phone123',
                        ],
                        'contacts' => [[
                            'profile' => ['name' => 'John Doe'],
                            'wa_id' => '60123456789',
                        ]],
                        'messages' => [[
                            'from' => '60123456789',
                            'id' => 'wamid.xxx',
                            'timestamp' => '1699999999',
                            'type' => 'text',
                            'text' => ['body' => 'Hello there!'],
                        ]],
                    ],
                    'field' => 'messages',
                ]],
            ]],
        ]);
    }

    private function getStatusUpdatePayload(): string
    {
        return json_encode([
            'object' => 'whatsapp_business_account',
            'entry' => [[
                'id' => '123',
                'changes' => [[
                    'value' => [
                        'messaging_product' => 'whatsapp',
                        'metadata' => [
                            'display_phone_number' => '15551234567',
                            'phone_number_id' => 'phone123',
                        ],
                        'statuses' => [[
                            'id' => 'wamid.xxx',
                            'status' => 'delivered',
                            'timestamp' => '1699999999',
                            'recipient_id' => '60123456789',
                        ]],
                    ],
                    'field' => 'messages',
                ]],
            ]],
        ]);
    }

    private function getButtonResponsePayload(): string
    {
        return json_encode([
            'object' => 'whatsapp_business_account',
            'entry' => [[
                'id' => '123',
                'changes' => [[
                    'value' => [
                        'messaging_product' => 'whatsapp',
                        'metadata' => [
                            'display_phone_number' => '15551234567',
                            'phone_number_id' => 'phone123',
                        ],
                        'contacts' => [[
                            'profile' => ['name' => 'John'],
                            'wa_id' => '60123456789',
                        ]],
                        'messages' => [[
                            'from' => '60123456789',
                            'id' => 'wamid.xxx',
                            'timestamp' => '1699999999',
                            'type' => 'interactive',
                            'interactive' => [
                                'type' => 'button_reply',
                                'button_reply' => [
                                    'id' => 'btn_yes',
                                    'title' => 'Yes',
                                ],
                            ],
                        ]],
                    ],
                    'field' => 'messages',
                ]],
            ]],
        ]);
    }

    private function getListReplyPayload(): string
    {
        return json_encode([
            'object' => 'whatsapp_business_account',
            'entry' => [[
                'id' => '123',
                'changes' => [[
                    'value' => [
                        'messaging_product' => 'whatsapp',
                        'metadata' => [
                            'display_phone_number' => '15551234567',
                            'phone_number_id' => 'phone123',
                        ],
                        'contacts' => [[
                            'profile' => ['name' => 'John'],
                            'wa_id' => '60123456789',
                        ]],
                        'messages' => [[
                            'from' => '60123456789',
                            'id' => 'wamid.xxx',
                            'timestamp' => '1699999999',
                            'type' => 'interactive',
                            'interactive' => [
                                'type' => 'list_reply',
                                'list_reply' => [
                                    'id' => 'item_1',
                                    'title' => 'Item One',
                                    'description' => 'First item',
                                ],
                            ],
                        ]],
                    ],
                    'field' => 'messages',
                ]],
            ]],
        ]);
    }

    private function getReplyMessagePayload(): string
    {
        return json_encode([
            'object' => 'whatsapp_business_account',
            'entry' => [[
                'id' => '123',
                'changes' => [[
                    'value' => [
                        'messaging_product' => 'whatsapp',
                        'metadata' => [
                            'display_phone_number' => '15551234567',
                            'phone_number_id' => 'phone123',
                        ],
                        'contacts' => [[
                            'profile' => ['name' => 'John'],
                            'wa_id' => '60123456789',
                        ]],
                        'messages' => [[
                            'from' => '60123456789',
                            'id' => 'wamid.xxx',
                            'timestamp' => '1699999999',
                            'type' => 'text',
                            'text' => ['body' => 'Reply message'],
                            'context' => [
                                'from' => '15551234567',
                                'id' => 'wamid.original',
                            ],
                        ]],
                    ],
                    'field' => 'messages',
                ]],
            ]],
        ]);
    }

    private function getImageMessagePayload(): string
    {
        return json_encode([
            'object' => 'whatsapp_business_account',
            'entry' => [[
                'id' => '123',
                'changes' => [[
                    'value' => [
                        'messaging_product' => 'whatsapp',
                        'metadata' => [
                            'display_phone_number' => '15551234567',
                            'phone_number_id' => 'phone123',
                        ],
                        'contacts' => [[
                            'profile' => ['name' => 'John'],
                            'wa_id' => '60123456789',
                        ]],
                        'messages' => [[
                            'from' => '60123456789',
                            'id' => 'wamid.xxx',
                            'timestamp' => '1699999999',
                            'type' => 'image',
                            'image' => [
                                'id' => 'media123',
                                'mime_type' => 'image/jpeg',
                                'sha256' => 'abc123',
                            ],
                        ]],
                    ],
                    'field' => 'messages',
                ]],
            ]],
        ]);
    }
}
