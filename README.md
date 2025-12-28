# WhatsApp Cloud SDK for PHP

[![Latest Version on Packagist](https://img.shields.io/packagist/v/whatsapp-cloud-api/sdk.svg?style=flat-square)](https://packagist.org/packages/whatsapp-cloud-api/sdk)
[![Total Downloads](https://img.shields.io/packagist/dt/whatsapp-cloud-api/sdk.svg?style=flat-square)](https://packagist.org/packages/whatsapp-cloud-api/sdk)
[![License](https://img.shields.io/packagist/l/whatsapp-cloud-api/sdk.svg?style=flat-square)](https://packagist.org/packages/whatsapp-cloud-api/sdk)

A powerful, elegant PHP SDK for the WhatsApp Cloud API. Send messages, handle webhooks, manage templates, and build conversational experiences with ease.

## Features

- ✅ Send text, media, location, contact, and interactive messages
- ✅ Template message support with dynamic parameters
- ✅ Interactive messages (buttons, lists, CTA URLs)
- ✅ Webhook handling with signature verification
- ✅ Template management (create, list, delete)
- ✅ Media upload and download
- ✅ Laravel integration with Facade and Service Provider
- ✅ Comprehensive error handling
- ✅ Retry logic for failed requests
- ✅ Full TypeScript-like fluent API

## Requirements

- PHP 8.1 or higher
- Guzzle HTTP client 7.0+
- A Meta Developer account with WhatsApp Business API access

## Installation

```bash
composer require whatsapp-cloud-api/sdk
```

### Laravel Installation

The package will auto-register its service provider. Publish the configuration:

```bash
php artisan vendor:publish --tag=whatsapp-config
```

Add your credentials to `.env`:

```env
WHATSAPP_ACCESS_TOKEN=your-access-token
WHATSAPP_PHONE_NUMBER_ID=your-phone-number-id
WHATSAPP_BUSINESS_ACCOUNT_ID=your-business-account-id
WHATSAPP_VERIFY_TOKEN=your-webhook-verify-token
WHATSAPP_APP_SECRET=your-app-secret
```

## Quick Start

### Basic Usage (Standalone)

```php
use WhatsAppCloudApi\WhatsApp;
use WhatsAppCloudApi\Messages\TextMessage;

$whatsapp = new WhatsApp([
    'access_token' => 'your-access-token',
    'phone_number_id' => 'your-phone-number-id',
]);

// Send a text message
$response = $whatsapp->sendText('60123456789', 'Hello, World!');

echo $response->getMessageId(); // wamid.xxx
```

### Laravel Usage

```php
use WhatsAppCloudApi\Laravel\Facades\WhatsApp;

// Send a text message
WhatsApp::sendText('60123456789', 'Hello from Laravel!');
```

## Sending Messages

### Text Messages

```php
use WhatsAppCloudApi\Messages\TextMessage;

// Simple way
$whatsapp->sendText('60123456789', 'Hello, World!');

// With URL preview
$whatsapp->sendText('60123456789', 'Check out https://example.com', previewUrl: true);

// Fluent API
$message = TextMessage::create('Hello, World!')
    ->to('60123456789')
    ->withPreview();

$whatsapp->send($message);
```

### Template Messages

```php
use WhatsAppCloudApi\Messages\TemplateMessage;

// Simple template
$whatsapp->sendTemplate(
    to: '60123456789',
    templateName: 'order_confirmation',
    language: 'en',
    bodyParams: ['John', 'ORD-12345', 'RM 150.00']
);

// With header image
$whatsapp->sendTemplate(
    to: '60123456789',
    templateName: 'promo_offer',
    language: 'en',
    bodyParams: ['20% OFF'],
    headerParams: ['image' => 'https://example.com/promo.jpg']
);

// Fluent API
$message = TemplateMessage::create('order_update', 'en')
    ->to('60123456789')
    ->headerImage('https://example.com/logo.png')
    ->body('John', 'ORD-12345', 'Delivered')
    ->addQuickReplyButton(0, 'track_order');

$whatsapp->send($message);
```

### Media Messages

```php
use WhatsAppCloudApi\Messages\MediaMessage;

// Image
$whatsapp->sendImage('60123456789', 'https://example.com/image.jpg', 'Check this out!');

// Document
$whatsapp->sendDocument(
    '60123456789',
    'https://example.com/invoice.pdf',
    filename: 'Invoice-001.pdf',
    caption: 'Your invoice is ready'
);

// Video
$whatsapp->sendVideo('60123456789', 'https://example.com/video.mp4', 'Watch this!');

// Audio
$whatsapp->sendAudio('60123456789', 'https://example.com/audio.mp3');

// Fluent API
$message = MediaMessage::image()
    ->url('https://example.com/photo.jpg')
    ->caption('Beautiful sunset!')
    ->to('60123456789');

$whatsapp->send($message);
```

### Location Messages

```php
use WhatsAppCloudApi\Messages\LocationMessage;

$whatsapp->sendLocation(
    '60123456789',
    latitude: 3.1390,
    longitude: 101.6869,
    name: 'Petronas Twin Towers',
    address: 'Kuala Lumpur City Centre, 50088 Kuala Lumpur'
);

// Fluent API
$message = LocationMessage::create(3.1390, 101.6869)
    ->name('KLCC')
    ->address('Kuala Lumpur, Malaysia')
    ->to('60123456789');

$whatsapp->send($message);
```

### Interactive Messages

#### Buttons (max 3)

```php
use WhatsAppCloudApi\Messages\InteractiveMessage;

$whatsapp->sendButtons(
    '60123456789',
    body: 'How would you like to proceed?',
    buttons: [
        'confirm' => 'Confirm Order',
        'modify' => 'Modify Order',
        'cancel' => 'Cancel',
    ],
    header: 'Order #12345',
    footer: 'Reply within 24 hours'
);

// Fluent API
$message = InteractiveMessage::buttons()
    ->header('Choose an option')
    ->body('What would you like to do?')
    ->footer('Tap a button to continue')
    ->addButton('btn_yes', 'Yes')
    ->addButton('btn_no', 'No')
    ->addButton('btn_maybe', 'Maybe Later')
    ->to('60123456789');

$whatsapp->send($message);
```

#### Lists

```php
$whatsapp->sendList(
    '60123456789',
    body: 'Please select your preferred delivery slot:',
    buttonText: 'View Slots',
    sections: [
        'Morning' => [
            ['id' => 'slot_9am', 'title' => '9:00 AM', 'description' => '9:00 AM - 11:00 AM'],
            ['id' => 'slot_11am', 'title' => '11:00 AM', 'description' => '11:00 AM - 1:00 PM'],
        ],
        'Afternoon' => [
            ['id' => 'slot_2pm', 'title' => '2:00 PM', 'description' => '2:00 PM - 4:00 PM'],
            ['id' => 'slot_4pm', 'title' => '4:00 PM', 'description' => '4:00 PM - 6:00 PM'],
        ],
    ],
    header: 'Delivery Slots'
);
```

### Reactions

```php
use WhatsAppCloudApi\Messages\ReactionMessage;

// React to a message
$message = ReactionMessage::create('wamid.xxx', '👍')
    ->to('60123456789');

$whatsapp->send($message);

// Remove reaction
$message = ReactionMessage::create('wamid.xxx', '')
    ->to('60123456789');

$whatsapp->send($message);
```

### Reply to a Message

```php
$message = TextMessage::create('Thanks for your order!')
    ->to('60123456789')
    ->replyTo('wamid.original-message-id');

$whatsapp->send($message);
```

## Webhooks

### Setup (Laravel)

Run the setup command for instructions:

```bash
php artisan whatsapp:webhook-setup --generate-token
```

### Handling Webhooks (Standalone)

```php
$handler = $whatsapp->webhook();

// Register handlers
$handler->onMessage(function ($payload) {
    $from = $payload->getFrom();
    $text = $payload->getText();

    echo "Message from {$from}: {$text}";
});

$handler->onButton(function ($payload) {
    $response = $payload->getInteractiveResponse();
    echo "Button clicked: " . $response['id'];
});

$handler->onStatus(function ($payload) {
    $status = $payload->getStatusValue();
    echo "Message status: " . $status->value;
});

// Handle incoming webhook
$payload = file_get_contents('php://input');
$signature = $_SERVER['HTTP_X_HUB_SIGNATURE_256'] ?? '';

$handler->handle($payload, $signature);
```

### Handling Webhooks (Laravel)

Create a listener for the events:

```php
// app/Listeners/WhatsAppMessageHandler.php
namespace App\Listeners;

use WhatsAppCloudApi\Laravel\Events\WhatsAppMessageReceived;
use WhatsAppCloudApi\Laravel\Facades\WhatsApp;

class WhatsAppMessageHandler
{
    public function handle(WhatsAppMessageReceived $event): void
    {
        $payload = $event->payload;

        // Get message details
        $from = $payload->getFrom();
        $name = $payload->getSenderName();
        $text = $payload->getText();

        // Mark as read
        WhatsApp::markAsRead($payload->getMessageId());

        // Reply
        WhatsApp::sendText($from, "Hi {$name}! You said: {$text}");
    }
}
```

Register the listener in `EventServiceProvider`:

```php
protected $listen = [
    \WhatsAppCloudApi\Laravel\Events\WhatsAppMessageReceived::class => [
        \App\Listeners\WhatsAppMessageHandler::class,
    ],
    \WhatsAppCloudApi\Laravel\Events\WhatsAppStatusUpdated::class => [
        \App\Listeners\WhatsAppStatusHandler::class,
    ],
];
```

## Template Management

```php
// List all templates
$templates = $whatsapp->templates()->all();

// Get specific template
$template = $whatsapp->templates()->get('order_confirmation');

// Create a text template
$whatsapp->templates()->createTextTemplate(
    name: 'welcome_message',
    category: TemplateCategory::MARKETING,
    language: 'en',
    bodyText: 'Welcome to {{1}}! We\'re glad to have you.',
    headerText: 'Welcome!',
    footerText: 'Reply STOP to unsubscribe'
);

// Create OTP template
$whatsapp->templates()->createOtpTemplate(
    name: 'login_otp',
    language: 'en',
    codeExpirationMinutes: 5
);

// Delete template
$whatsapp->templates()->delete('old_template');
```

## Media Handling

```php
// Upload media
$result = $whatsapp->uploadMedia('/path/to/file.jpg', 'image/jpeg');
$mediaId = $result['id'];

// Use uploaded media
$message = MediaMessage::image()
    ->id($mediaId)
    ->caption('Uploaded image')
    ->to('60123456789');

$whatsapp->send($message);

// Get media URL
$url = $whatsapp->getMediaUrl($mediaId);

// Download media
$content = $whatsapp->downloadMedia($url);
file_put_contents('/path/to/save.jpg', $content);

// Delete media
$whatsapp->deleteMedia($mediaId);
```

## Error Handling

```php
use WhatsAppCloudApi\Exceptions\ApiException;
use WhatsAppCloudApi\Exceptions\AuthenticationException;
use WhatsAppCloudApi\Exceptions\ValidationException;

try {
    $whatsapp->sendText('invalid', 'Hello');
} catch (AuthenticationException $e) {
    // Invalid or expired token
    echo "Auth error: " . $e->getMessage();
} catch (ValidationException $e) {
    // Invalid input
    echo "Validation error: " . $e->getMessage();
    print_r($e->getErrors());
} catch (ApiException $e) {
    // API error
    echo "API error: " . $e->getMessage();
    echo "Error code: " . $e->getErrorCode();
    echo "Trace ID: " . $e->getFbTraceId();

    if ($e->isRetryable()) {
        // Retry the request
    }
}
```

## Artisan Commands (Laravel)

```bash
# Send a test message
php artisan whatsapp:test 60123456789 --message="Hello!"

# List templates
php artisan whatsapp:templates
php artisan whatsapp:templates --status=APPROVED

# Webhook setup instructions
php artisan whatsapp:webhook-setup
php artisan whatsapp:webhook-setup --generate-token
```

## Configuration Options

```php
$whatsapp = new WhatsApp([
    // Required
    'access_token' => 'your-access-token',
    'phone_number_id' => 'your-phone-number-id',

    // Optional
    'business_account_id' => 'your-business-account-id', // For template management
    'api_version' => 'v18.0',                            // API version
    'timeout' => 30,                                      // Request timeout (seconds)
    'retry_attempts' => 3,                                // Number of retry attempts
    'retry_delay' => 1000,                                // Delay between retries (ms)

    // Webhook
    'verify_token' => 'your-verify-token',               // Webhook verification
    'app_secret' => 'your-app-secret',                   // Signature verification

    // Logging (PSR-3 logger)
    'logger' => $myLogger,
]);
```

## Getting Your Credentials

1. Go to [Meta Developer Portal](https://developers.facebook.com/)
2. Create or select your app
3. Add WhatsApp product to your app
4. Go to WhatsApp > API Setup
5. Copy your:
   - **Access Token** (temporary or permanent)
   - **Phone Number ID**
   - **WhatsApp Business Account ID**

## Support

- [Documentation](https://github.com/whatsapp-cloud-api/sdk)
- [Issue Tracker](https://github.com/whatsapp-cloud-api/sdk/issues)
- [WhatsApp Cloud API Docs](https://developers.facebook.com/docs/whatsapp/cloud-api)

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
