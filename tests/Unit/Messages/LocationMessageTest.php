<?php

declare(strict_types=1);

namespace CloudApi\WhatsApp\Tests\Unit\Messages;

use PHPUnit\Framework\TestCase;
use CloudApi\WhatsApp\Messages\LocationMessage;

class LocationMessageTest extends TestCase
{
    public function test_can_create_location_message(): void
    {
        $message = LocationMessage::create(3.1390, 101.6869)
            ->to('60123456789');

        $payload = $message->toArray();

        $this->assertSame('location', $payload['type']);
        $this->assertSame(3.1390, $payload['location']['latitude']);
        $this->assertSame(101.6869, $payload['location']['longitude']);
    }

    public function test_can_set_name_and_address(): void
    {
        $message = LocationMessage::create(3.1390, 101.6869)
            ->name('Petronas Twin Towers')
            ->address('Kuala Lumpur City Centre, 50088 Kuala Lumpur')
            ->to('60123456789');

        $payload = $message->toArray();

        $this->assertSame('Petronas Twin Towers', $payload['location']['name']);
        $this->assertSame('Kuala Lumpur City Centre, 50088 Kuala Lumpur', $payload['location']['address']);
    }

    public function test_can_update_coordinates(): void
    {
        $message = LocationMessage::create(0, 0)
            ->coordinates(1.3521, 103.8198)
            ->to('60123456789');

        $payload = $message->toArray();

        $this->assertSame(1.3521, $payload['location']['latitude']);
        $this->assertSame(103.8198, $payload['location']['longitude']);
    }

    public function test_name_and_address_are_optional(): void
    {
        $message = LocationMessage::create(3.1390, 101.6869)
            ->to('60123456789');

        $payload = $message->toArray();

        $this->assertArrayNotHasKey('name', $payload['location']);
        $this->assertArrayNotHasKey('address', $payload['location']);
    }

    public function test_generates_correct_payload_structure(): void
    {
        $message = LocationMessage::create(3.1390, 101.6869)
            ->name('Test Location')
            ->to('60123456789');

        $payload = $message->toArray();

        $this->assertSame('whatsapp', $payload['messaging_product']);
        $this->assertSame('individual', $payload['recipient_type']);
        $this->assertSame('60123456789', $payload['to']);
        $this->assertSame('location', $payload['type']);
    }
}
