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
                $failureKey = 'database-backup.daily-failed';
                if (Cache::has($failureKey)) {
                    return;
                }

                $lock = Cache::lock('database-backup.daily', 600);

                if (! $lock->get()) {
                    return;
                }

                try {
                    $backups = app(DatabaseBackupService::class);
                    if (! $backups->hasBackupForToday()) {
                        $backups->create('automatic');
                    }
                    Cache::forget($failureKey);
                } catch (Throwable $exception) {
                    Cache::put(
                        $failureKey,
                        true,
                        now()->addMinutes(max(1, (int) config('backup.retry_after_minutes', 30)))
                    );
                    Log::error('Automatic database backup failed.', ['exception' => $exception]);
                } finally {
                    $lock->release();
                }
            });
        }

        return $response;
    }
}
