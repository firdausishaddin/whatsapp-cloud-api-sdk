<?php

declare(strict_types=1);

namespace CloudApi\WhatsApp\Messages;

use CloudApi\WhatsApp\Enums\MessageType;

/**
 * A location message.
 */
class LocationMessage extends Message
{
    private float $latitude;
    private float $longitude;
    private ?string $name = null;
    private ?string $address = null;

    public function __construct(float $latitude = 0, float $longitude = 0)
    {
        $this->latitude = $latitude;
        $this->longitude = $longitude;
    }

    /**
     * Create a new location message.
     */
    public static function create(float $latitude, float $longitude): self
    {
        return new self($latitude, $longitude);
    }

    /**
     * Set the coordinates.
     */
    public function coordinates(float $latitude, float $longitude): self
    {
        $this->latitude = $latitude;
        $this->longitude = $longitude;

        return $this;
    }

    /**
     * Set the location name.
     */
    public function name(string $name): self
    {
        $this->name = $name;

        return $this;
    }

    /**
     * Set the location address.
     */
    public function address(string $address): self
    {
        $this->address = $address;

        return $this;
    }

    /**
     * {@inheritdoc}
     */
    public function getType(): string
    {
        return MessageType::LOCATION->value;
    }

    /**
     * {@inheritdoc}
     */
    protected function getPayload(): array
    {
        $payload = [
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
        ];

        if ($this->name) {
            $payload['name'] = $this->name;
        }

        if ($this->address) {
            $payload['address'] = $this->address;
        }

        return $payload;
    }
}
