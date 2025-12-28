<?php

declare(strict_types=1);

namespace CloudApi\WhatsApp\Tests\Unit\Messages;

use PHPUnit\Framework\TestCase;
use CloudApi\WhatsApp\Messages\MediaMessage;

class MediaMessageTest extends TestCase
{
    public function test_can_create_image_message(): void
    {
        $message = MediaMessage::image()
            ->url('https://example.com/image.jpg')
            ->caption('Check this out!')
            ->to('60123456789');

        $payload = $message->toArray();

        $this->assertSame('image', $payload['type']);
        $this->assertSame('https://example.com/image.jpg', $payload['image']['link']);
        $this->assertSame('Check this out!', $payload['image']['caption']);
    }

    public function test_can_create_video_message(): void
    {
        $message = MediaMessage::video()
            ->url('https://example.com/video.mp4')
            ->caption('Watch this')
            ->to('60123456789');

        $payload = $message->toArray();

        $this->assertSame('video', $payload['type']);
        $this->assertSame('https://example.com/video.mp4', $payload['video']['link']);
    }

    public function test_can_create_document_message(): void
    {
        $message = MediaMessage::document()
            ->url('https://example.com/invoice.pdf')
            ->filename('invoice.pdf')
            ->caption('Your invoice')
            ->to('60123456789');

        $payload = $message->toArray();

        $this->assertSame('document', $payload['type']);
        $this->assertSame('invoice.pdf', $payload['document']['filename']);
        $this->assertSame('Your invoice', $payload['document']['caption']);
    }

    public function test_can_create_audio_message(): void
    {
        $message = MediaMessage::audio()
            ->url('https://example.com/audio.mp3')
            ->to('60123456789');

        $payload = $message->toArray();

        $this->assertSame('audio', $payload['type']);
        $this->assertArrayNotHasKey('caption', $payload['audio']);
    }

    public function test_can_create_sticker_message(): void
    {
        $message = MediaMessage::sticker()
            ->url('https://example.com/sticker.webp')
            ->to('60123456789');

        $payload = $message->toArray();

        $this->assertSame('sticker', $payload['type']);
    }

    public function test_can_use_media_id(): void
    {
        $message = MediaMessage::image()
            ->id('media_12345')
            ->to('60123456789');

        $payload = $message->toArray();

        $this->assertSame('media_12345', $payload['image']['id']);
        $this->assertArrayNotHasKey('link', $payload['image']);
    }

    public function test_url_clears_media_id(): void
    {
        $message = MediaMessage::image()
            ->id('media_12345')
            ->url('https://example.com/image.jpg')
            ->to('60123456789');

        $payload = $message->toArray();

        $this->assertArrayNotHasKey('id', $payload['image']);
        $this->assertSame('https://example.com/image.jpg', $payload['image']['link']);
    }

    public function test_audio_ignores_caption(): void
    {
        $message = MediaMessage::audio()
            ->url('https://example.com/audio.mp3')
            ->caption('This should be ignored')
            ->to('60123456789');

        $payload = $message->toArray();

        $this->assertArrayNotHasKey('caption', $payload['audio']);
    }

    public function test_filename_only_applies_to_documents(): void
    {
        $message = MediaMessage::image()
            ->url('https://example.com/image.jpg')
            ->filename('ignored.jpg')
            ->to('60123456789');

        $payload = $message->toArray();

        $this->assertArrayNotHasKey('filename', $payload['image']);
    }
}
