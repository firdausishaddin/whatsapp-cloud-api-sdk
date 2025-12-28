<?php

declare(strict_types=1);

namespace CloudApi\WhatsApp\Laravel\Commands;

use Illuminate\Console\Command;
use CloudApi\WhatsApp\WhatsApp;

class TemplateListCommand extends Command
{
    protected $signature = 'whatsapp:templates
        {--status= : Filter by status (APPROVED, PENDING, REJECTED)}
        {--name= : Filter by template name}';

    protected $description = 'List all WhatsApp message templates';

    public function handle(WhatsApp $whatsapp): int
    {
        $this->info('Fetching templates...');

        try {
            $templates = $whatsapp->templates()->all([
                'status' => $this->option('status'),
                'name' => $this->option('name'),
            ]);

            if (empty($templates)) {
                $this->warn('No templates found.');

                return self::SUCCESS;
            }

            $headers = ['Name', 'Status', 'Category', 'Language'];
            $rows = [];

            foreach ($templates as $template) {
                $rows[] = [
                    $template['name'],
                    $template['status'],
                    $template['category'],
                    $template['language'],
                ];
            }

            $this->table($headers, $rows);
            $this->info(count($templates) . ' template(s) found.');

            return self::SUCCESS;
        } catch (\Exception $e) {
            $this->error("❌ Error: {$e->getMessage()}");

            return self::FAILURE;
        }
    }
}
