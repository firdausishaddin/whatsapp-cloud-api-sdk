<?php

declare(strict_types=1);

namespace CloudApi\WhatsApp\Laravel\Commands;

use Illuminate\Console\Command;
use CloudApi\WhatsApp\WhatsApp;

class SendTestMessageCommand extends Command
{
    protected $signature = 'whatsapp:test
        {phone : The phone number to send the message to (in E.164 format)}
        {--message= : The message to send (default: "Hello from WhatsApp Cloud SDK!")}';

    protected $description = 'Send a test message via WhatsApp';

    public function handle(WhatsApp $whatsapp): int
    {
        $phone = $this->argument('phone');
        $message = $this->option('message') ?? 'Hello from WhatsApp Cloud SDK! 🚀';

        $this->info("Sending test message to {$phone}...");

        try {
            $response = $whatsapp->sendText($phone, $message);

            if ($response->isSuccess()) {
                $this->info('✅ Message sent successfully!');
                $this->line("Message ID: {$response->getMessageId()}");

                return self::SUCCESS;
            }

            $this->error('❌ Failed to send message');
            $this->line(json_encode($response->getData(), JSON_PRETTY_PRINT));

            return self::FAILURE;
        } catch (\Exception $e) {
            $this->error("❌ Error: {$e->getMessage()}");

            return self::FAILURE;
        }
    }
}
