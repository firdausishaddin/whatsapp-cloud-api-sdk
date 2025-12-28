<?php

declare(strict_types=1);

namespace CloudApi\WhatsApp\Tests\Unit\Messages;

use PHPUnit\Framework\TestCase;
use CloudApi\WhatsApp\Messages\TemplateMessage;

class TemplateMessageTest extends TestCase
{
    public function test_can_create_template_message(): void
    {
        $message = TemplateMessage::create('order_confirmation', 'en');

        $this->assertSame('template', $message->getType());
    }

    public function test_can_set_body_parameters(): void
    {
        $message = TemplateMessage::create('order_confirmation', 'en')
            ->to('60123456789')
            ->body('John', 'ORD-123', 'RM 50.00');

        $payload = $message->toArray();

        $this->assertSame('order_confirmation', $payload['template']['name']);
        $this->assertSame('en', $payload['template']['language']['code']);

        $bodyComponent = collect($payload['template']['components'])
            ->firstWhere('type', 'body');

        $this->assertNotNull($bodyComponent);
        $this->assertCount(3, $bodyComponent['parameters']);
        $this->assertSame('John', $bodyComponent['parameters'][0]['text']);
    }

    public function test_can_set_header_image(): void
    {
        $message = TemplateMessage::create('promo', 'en')
            ->to('60123456789')
            ->headerImage('https://example.com/image.jpg')
            ->body('Special Offer');

        $payload = $message->toArray();

        $headerComponent = collect($payload['template']['components'])
            ->firstWhere('type', 'header');

        $this->assertNotNull($headerComponent);
        $this->assertSame('image', $headerComponent['parameters'][0]['type']);
        $this->assertSame('https://example.com/image.jpg', $headerComponent['parameters'][0]['image']['link']);
    }

    public function test_can_set_header_document(): void
    {
        $message = TemplateMessage::create('invoice', 'en')
            ->to('60123456789')
            ->headerDocument('https://example.com/doc.pdf', 'invoice.pdf');

        $payload = $message->toArray();

        $headerComponent = collect($payload['template']['components'])
            ->firstWhere('type', 'header');

        $this->assertSame('document', $headerComponent['parameters'][0]['type']);
        $this->assertSame('invoice.pdf', $headerComponent['parameters'][0]['document']['filename']);
    }

    public function test_can_add_quick_reply_button(): void
    {
        $message = TemplateMessage::create('confirm', 'en')
            ->to('60123456789')
            ->addQuickReplyButton(0, 'yes_payload')
            ->addQuickReplyButton(1, 'no_payload');

        $payload = $message->toArray();

        $buttons = collect($payload['template']['components'])
            ->filter(fn($c) => $c['type'] === 'button')
            ->values()
            ->all();

        $this->assertCount(2, $buttons);
        $this->assertSame('quick_reply', $buttons[0]['sub_type']);
        $this->assertSame(0, $buttons[0]['index']);
    }

    public function test_can_add_url_button(): void
    {
        $message = TemplateMessage::create('order_status', 'en')
            ->to('60123456789')
            ->addUrlButton(0, 'order/12345');

        $payload = $message->toArray();

        $buttonComponent = collect($payload['template']['components'])
            ->firstWhere('sub_type', 'url');

        $this->assertNotNull($buttonComponent);
        $this->assertSame('order/12345', $buttonComponent['parameters'][0]['text']);
    }
}
