<?php

namespace App\Console\Commands;

use App\Services\DatabaseBackupService;
use Illuminate\Console\Command;
use Throwable;

class DatabaseBackupCommand extends Command
{
    protected $signature = 'backup:database {--tag=automatic : Optional filename tag}';

    protected $description = 'Create a private database backup and remove backups beyond the retention limit';

    public function handle(DatabaseBackupService $backups): int
    {
        try {
            $backup = $backups->create((string) $this->option('tag'));
            $this->info('Backup created: '.$backup['name'].' ('.number_format($backup['size']).' bytes)');

            return self::SUCCESS;
        } catch (Throwable $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }
    }
}
