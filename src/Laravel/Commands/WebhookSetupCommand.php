<?php

declare(strict_types=1);

namespace CloudApi\WhatsApp\Laravel\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Str;

class WebhookSetupCommand extends Command
{
    protected $signature = 'whatsapp:webhook-setup
        {--generate-token : Generate a new verify token}';

    protected $description = 'Display webhook setup instructions';

    public function handle(): int
    {
        $this->newLine();
        $this->info('🔧 WhatsApp Webhook Setup');
        $this->line('=' . str_repeat('=', 50));
        $this->newLine();

        // Generate verify token if requested
        if ($this->option('generate-token')) {
            $token = Str::random(32);
            $this->info('Generated Verify Token:');
            $this->line($token);
            $this->newLine();
            $this->warn('Add this to your .env file:');
            $this->line("WHATSAPP_VERIFY_TOKEN={$token}");
            $this->newLine();
        }

        // Display current configuration
        $webhookPath = config('whatsapp.webhook.path', 'webhook/whatsapp');
        $verifyToken = config('whatsapp.verify_token');
        $appUrl = config('app.url');

        $this->info('📌 Webhook Configuration:');
        $this->newLine();

        $this->line("  Callback URL: <info>{$appUrl}/{$webhookPath}</info>");
        $this->line("  Verify Token: <info>" . ($verifyToken ? '***configured***' : 'NOT SET') . "</info>");
        $this->newLine();

        // Instructions
        $this->info('📋 Setup Instructions:');
        $this->newLine();
        $this->line('  1. Go to Meta Developer Portal');
        $this->line('     https://developers.facebook.com/apps/');
        $this->newLine();
        $this->line('  2. Select your app → WhatsApp → Configuration');
        $this->newLine();
        $this->line('  3. Under "Webhooks", click "Edit"');
        $this->newLine();
        $this->line('  4. Enter the following:');
        $this->line("     Callback URL: {$appUrl}/{$webhookPath}");
        $this->line("     Verify Token: [Your WHATSAPP_VERIFY_TOKEN from .env]");
        $this->newLine();
        $this->line('  5. Subscribe to these webhook fields:');
        $this->line('     ✓ messages');
        $this->line('     ✓ message_template_status_update (optional)');
        $this->newLine();
        $this->line('  6. Click "Verify and Save"');
        $this->newLine();

        // Environment variables
        $this->info('🔑 Required Environment Variables:');
        $this->newLine();
        $this->line('  WHATSAPP_ACCESS_TOKEN=your-access-token');
        $this->line('  WHATSAPP_PHONE_NUMBER_ID=your-phone-number-id');
        $this->line('  WHATSAPP_BUSINESS_ACCOUNT_ID=your-business-account-id');
        $this->line('  WHATSAPP_VERIFY_TOKEN=your-verify-token');
        $this->line('  WHATSAPP_APP_SECRET=your-app-secret (optional, for signature verification)');
        $this->newLine();

        if (!$verifyToken) {
            $this->warn('⚠️  WHATSAPP_VERIFY_TOKEN is not set. Run this command with --generate-token to generate one.');
        }

        return self::SUCCESS;
    }
}
