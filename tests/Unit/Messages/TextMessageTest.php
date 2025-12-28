<?php

declare(strict_types=1);

namespace CloudApi\WhatsApp\Tests\Unit\Messages;

use PHPUnit\Framework\TestCase;
use CloudApi\WhatsApp\Messages\TextMessage;

class TextMessageTest extends TestCase
{
    public function test_can_create_text_message(): void
    {
        $message = TextMessage::create('Hello, World!');

        $this->assertSame('text', $message->getType());
        $this->assertSame('Hello, World!', $message->getBody());
    }

    public function test_can_set_recipient(): void
    {
        $message = TextMessage::create('Hello')
            ->to('60123456789');

        $this->assertSame('60123456789', $message->getTo());
    }

    public function test_removes_non_numeric_characters_from_phone(): void
    {
        $message = TextMessage::create('Hello')
            ->to('+60 123-456-789');

        $this->assertSame('60123456789', $message->getTo());
    }

    public function test_can_enable_url_preview(): void
    {
        $message = TextMessage::create('Check https://example.com')
            ->to('60123456789')
            ->withPreview();

        $payload = $message->toArray();

        $this->assertTrue($payload['text']['preview_url']);
    }

    public function test_can_disable_url_preview(): void
    {
        $message = TextMessage::create('Check https://example.com')
            ->to('60123456789')
            ->withPreview()
            ->withoutPreview();

        $payload = $message->toArray();

        $this->assertFalse($payload['text']['preview_url']);
    }

    public function test_generates_correct_payload(): void
    {
        $message = TextMessage::create('Hello, World!')
            ->to('60123456789');

        $payload = $message->toArray();

        $this->assertSame('whatsapp', $payload['messaging_product']);
        $this->assertSame('individual', $payload['recipient_type']);
        $this->assertSame('60123456789', $payload['to']);
        $this->assertSame('text', $payload['type']);
        $this->assertSame('Hello, World!', $payload['text']['body']);
    }

    public function test_can_reply_to_message(): void
    {
        $message = TextMessage::create('Reply!')
            ->to('60123456789')
            ->replyTo('wamid.original123');

        $payload = $message->toArray();

        $this->assertArrayHasKey('context', $payload);
        $this->assertSame('wamid.original123', $payload['context']['message_id']);
    }
}
