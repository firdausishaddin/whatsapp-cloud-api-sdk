<?php

declare(strict_types=1);

namespace CloudApi\WhatsApp\Tests\Unit\Messages;

use PHPUnit\Framework\TestCase;
use CloudApi\WhatsApp\Messages\InteractiveMessage;

class InteractiveMessageTest extends TestCase
{
    public function test_can_create_button_message(): void
    {
        $message = InteractiveMessage::buttons()
            ->body('Choose an option')
            ->addButton('btn_1', 'Option 1')
            ->addButton('btn_2', 'Option 2')
            ->to('60123456789');

        $payload = $message->toArray();

        $this->assertSame('interactive', $payload['type']);
        $this->assertSame('button', $payload['interactive']['type']);
        $this->assertSame('Choose an option', $payload['interactive']['body']['text']);
        $this->assertCount(2, $payload['interactive']['action']['buttons']);
    }

    public function test_button_message_limits_to_three_buttons(): void
    {
        $message = InteractiveMessage::buttons()
            ->body('Choose')
            ->addButton('btn_1', 'One')
            ->addButton('btn_2', 'Two')
            ->addButton('btn_3', 'Three')
            ->addButton('btn_4', 'Four') // Should be ignored
            ->to('60123456789');

        $payload = $message->toArray();

        $this->assertCount(3, $payload['interactive']['action']['buttons']);
    }

    public function test_can_create_list_message(): void
    {
        $message = InteractiveMessage::list()
            ->header('Menu')
            ->body('Please select an item')
            ->footer('Prices include tax')
            ->buttonText('View Menu')
            ->addSection('Drinks', [
                ['id' => 'coffee', 'title' => 'Coffee', 'description' => 'Hot brewed coffee'],
                ['id' => 'tea', 'title' => 'Tea', 'description' => 'Green tea'],
            ])
            ->to('60123456789');

        $payload = $message->toArray();

        $this->assertSame('list', $payload['interactive']['type']);
        $this->assertSame('Menu', $payload['interactive']['header']['text']);
        $this->assertSame('View Menu', $payload['interactive']['action']['button']);
        $this->assertCount(1, $payload['interactive']['action']['sections']);
        $this->assertCount(2, $payload['interactive']['action']['sections'][0]['rows']);
    }

    public function test_can_set_header_image(): void
    {
        $message = InteractiveMessage::buttons()
            ->headerImage('https://example.com/image.jpg')
            ->body('Check this out')
            ->addButton('btn', 'Click')
            ->to('60123456789');

        $payload = $message->toArray();

        $this->assertSame('image', $payload['interactive']['header']['type']);
        $this->assertSame('https://example.com/image.jpg', $payload['interactive']['header']['image']['link']);
    }

    public function test_can_create_cta_url_message(): void
    {
        $message = InteractiveMessage::ctaUrl()
            ->body('Visit our website')
            ->ctaButton('Learn More', 'https://example.com')
            ->to('60123456789');

        $payload = $message->toArray();

        $this->assertSame('cta_url', $payload['interactive']['type']);
        $this->assertSame('cta_url', $payload['interactive']['action']['name']);
        $this->assertSame('Learn More', $payload['interactive']['action']['parameters']['display_text']);
        $this->assertSame('https://example.com', $payload['interactive']['action']['parameters']['url']);
    }

    public function test_can_create_location_request(): void
    {
        $message = InteractiveMessage::locationRequest()
            ->body('Please share your delivery location')
            ->to('60123456789');

        $payload = $message->toArray();

        $this->assertSame('location_request_message', $payload['interactive']['type']);
        $this->assertSame('send_location', $payload['interactive']['action']['name']);
    }
}
