<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\File;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class BackupController extends Controller
{
    public function download(): BinaryFileResponse|RedirectResponse
    {
        $connection = config('database.default');

        if ($connection === 'sqlite') {
            $path = database_path('database.sqlite');

            if (! File::exists($path)) {
                return back()->with('error', 'ملف قاعدة البيانات غير موجود.');
            }

            return response()->download($path, 'backup_'.date('Y-m-d_His').'.sqlite');
        }

        if ($connection !== 'mysql') {
            return back()->with('error', 'النسخ الاحتياطي متاح حالياً لـ MySQL و SQLite فقط.');
        }

        $backupDir = storage_path('app/backups');
        File::ensureDirectoryExists($backupDir);

        $filename = 'backup_'.date('Y-m-d_His').'.sql';
        $filepath = $backupDir.'/'.$filename;

        $mysqldump = $this->findMysqldump();
        if (! $mysqldump) {
            return back()->with('error', 'لم يُعثر على mysqldump. تأكد من تثبيت MySQL في Laragon.');
        }

        $host = config('database.connections.mysql.host', '127.0.0.1');
        $port = config('database.connections.mysql.port', '3306');
        $database = config('database.connections.mysql.database');
        $username = config('database.connections.mysql.username', 'root');
        $password = config('database.connections.mysql.password', '');

        $passwordArg = $password !== '' ? ' -p'.escapeshellarg($password) : '';

        $command = sprintf(
            '%s -h %s -P %s -u %s%s %s > %s',
            escapeshellarg($mysqldump),
            escapeshellarg($host),
            escapeshellarg((string) $port),
            escapeshellarg($username),
            $passwordArg,
            escapeshellarg($database),
            escapeshellarg($filepath)
        );

        exec($command, $output, $code);

        if ($code !== 0 || ! File::exists($filepath) || File::size($filepath) === 0) {
            return back()->with('error', 'فشل إنشاء النسخة الاحتياطية. تحقق من إعدادات قاعدة البيانات.');
        }

        return response()->download($filepath, $filename)->deleteFileAfterSend(true);
    }

    private function findMysqldump(): ?string
    {
        $candidates = [
            'C:\\laragon\\bin\\mysql',
            'C:\\xampp\\mysql\\bin',
        ];

        foreach ($candidates as $base) {
            if (! is_dir($base)) {
                continue;
            }
            foreach (glob($base.'/*/bin/mysqldump.exe') ?: [] as $path) {
                return $path;
            }
            $direct = $base.'\\bin\\mysqldump.exe';
            if (file_exists($direct)) {
                return $direct;
            }
        }

        $which = shell_exec('where mysqldump 2>nul');

        return $which ? trim(explode("\n", $which)[0]) : null;
    }
}
