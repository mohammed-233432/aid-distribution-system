<?php

namespace App\Http\Middleware;

use App\Services\DatabaseBackupService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class EnsureDailyBackup
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (config('backup.enabled') && $request->user() && ! App::runningUnitTests()) {
            App::terminating(function (): void {
                $lock = Cache::lock('database-backup.daily', 600);

                if (! $lock->get()) {
                    return;
                }

                try {
                    $backups = app(DatabaseBackupService::class);
                    if (! $backups->hasBackupForToday()) {
                        $backups->create('automatic');
                    }
                } catch (Throwable $exception) {
                    Log::error('Automatic database backup failed.', ['exception' => $exception]);
                } finally {
                    $lock->release();
                }
            });
        }

        return $response;
    }
}
