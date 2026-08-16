<?php

namespace App\Services;

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use RuntimeException;
use Symfony\Component\Process\Process;

class DatabaseBackupService
{
    public function all(): array
    {
        $directory = $this->directory();
        File::ensureDirectoryExists($directory, 0700, true);

        return collect(File::files($directory))
            ->filter(fn ($file) => $file->getExtension() === 'sql')
            ->sortByDesc(fn ($file) => $file->getMTime())
            ->map(fn ($file) => $this->describe($file->getPathname()))
            ->values()
            ->all();
    }

    public function create(?string $tag = null): array
    {
        $this->ensureMysql();
        $directory = $this->directory();
        File::ensureDirectoryExists($directory, 0700, true);

        $database = $this->databaseName();
        $safeDatabase = preg_replace('/[^A-Za-z0-9_-]+/', '-', $database) ?: 'database';
        $safeTag = $tag ? '-'.trim(preg_replace('/[^A-Za-z0-9_-]+/', '-', $tag), '-') : '';
        $baseName = sprintf('%s-%s%s', $safeDatabase, now()->format('Y-m-d_His'), $safeTag);
        $filename = $baseName.'.sql';
        $counter = 2;
        while (File::exists($directory.DIRECTORY_SEPARATOR.$filename)) {
            $filename = $baseName.'-'.$counter.'.sql';
            $counter++;
        }
        $path = $directory.DIRECTORY_SEPARATOR.$filename;
        $partial = $path.'.part';

        $process = new Process(array_merge($this->mysqlConnectionArguments(config('backup.dump_binary', 'mysqldump')), [
            '--single-transaction',
            '--quick',
            '--routines',
            '--triggers',
            '--no-tablespaces',
            '--default-character-set=utf8mb4',
            '--result-file='.$partial,
            $database,
        ]), base_path(), $this->mysqlEnvironment());
        $process->setTimeout((int) config('backup.timeout', 600));
        $process->run();

        if (! $process->isSuccessful() || ! is_file($partial) || filesize($partial) === 0) {
            File::delete($partial);
            throw new RuntimeException('تعذر إنشاء النسخة الاحتياطية: '.trim($process->getErrorOutput() ?: $process->getOutput()));
        }

        if (! rename($partial, $path)) {
            File::delete($partial);
            throw new RuntimeException('تعذر اعتماد ملف النسخة الاحتياطية النهائي.');
        }

        $this->prune();

        return $this->describe($path);
    }

    public function hasBackupForToday(): bool
    {
        return collect($this->all())->contains(
            fn ($backup) => $backup['created_at']->isSameDay(today())
        );
    }

    public function path(string $filename): string
    {
        if ($filename !== basename($filename) || ! preg_match('/\A[A-Za-z0-9._-]+\.sql\z/', $filename)) {
            throw new RuntimeException('اسم ملف النسخة الاحتياطية غير صالح.');
        }

        $directory = realpath($this->directory());
        $path = realpath($this->directory().DIRECTORY_SEPARATOR.$filename);

        if ($directory === false || $path === false || dirname($path) !== $directory || ! is_file($path)) {
            throw new RuntimeException('ملف النسخة الاحتياطية غير موجود.');
        }

        return $path;
    }

    public function delete(string $filename): void
    {
        if (count($this->all()) <= 1) {
            throw new RuntimeException('لا يمكن حذف آخر نسخة احتياطية موجودة.');
        }

        if (! File::delete($this->path($filename))) {
            throw new RuntimeException('تعذر حذف النسخة الاحتياطية.');
        }
    }

    public function restore(string $filename): array
    {
        $this->ensureMysql();
        $source = $this->path($filename);
        $temporaryDatabase = substr($this->databaseName().'_restore_check_'.Str::lower(Str::random(8)), 0, 64);
        DB::statement('CREATE DATABASE `'.$temporaryDatabase.'` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');

        try {
            $validation = $this->importInto($source, $temporaryDatabase);
            if (! $validation->isSuccessful()) {
                throw new RuntimeException('ملف النسخة غير صالح للاستعادة: '.trim($validation->getErrorOutput()));
            }
        } finally {
            DB::statement('DROP DATABASE IF EXISTS `'.$temporaryDatabase.'`');
        }

        $safetyBackup = $this->create('before-restore');
        $this->dropCurrentTables();
        DB::disconnect();

        $process = $this->importInto($source, $this->databaseName());

        if (! $process->isSuccessful()) {
            DB::reconnect();
            $this->dropCurrentTables();
            DB::disconnect();
            $rollback = $this->importInto($safetyBackup['path'], $this->databaseName());
            $message = $rollback->isSuccessful()
                ? 'فشلت الاستعادة وتم إرجاع البيانات الحالية تلقائيًا من نسخة الأمان.'
                : 'فشلت الاستعادة وفشل الرجوع التلقائي. استخدم نسخة الأمان '.$safetyBackup['name'].'.';

            throw new RuntimeException($message.' التفاصيل: '.trim($process->getErrorOutput()));
        }

        return $safetyBackup;
    }

    private function prune(): void
    {
        $keep = max(1, (int) config('backup.keep', 30));

        collect($this->all())->slice($keep)->each(fn ($backup) => File::delete($backup['path']));
    }

    private function dropCurrentTables(): void
    {
        $tables = DB::select("SELECT TABLE_NAME FROM information_schema.tables WHERE table_schema = ? AND table_type = 'BASE TABLE'", [$this->databaseName()]);
        if ($tables === []) {
            return;
        }

        $quoted = collect($tables)
            ->map(fn ($table) => '`'.str_replace('`', '``', $table->TABLE_NAME).'`')
            ->implode(',');
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::statement('DROP TABLE '.$quoted);
        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }

    private function importInto(string $source, string $database): Process
    {
        $stream = fopen($source, 'rb');
        if ($stream === false) {
            throw new RuntimeException('تعذر قراءة ملف النسخة الاحتياطية.');
        }

        try {
            $process = new Process(array_merge($this->mysqlConnectionArguments(config('backup.client_binary', 'mysql')), [
                '--default-character-set=utf8mb4',
                $database,
            ]), base_path(), $this->mysqlEnvironment());
            $process->setInput($stream);
            $process->setTimeout((int) config('backup.timeout', 600));
            $process->run();
        } finally {
            fclose($stream);
        }

        return $process;
    }

    private function describe(string $path): array
    {
        return [
            'name' => basename($path),
            'path' => $path,
            'size' => filesize($path) ?: 0,
            'created_at' => CarbonImmutable::createFromTimestamp(filemtime($path) ?: time()),
        ];
    }

    private function directory(): string
    {
        return (string) config('backup.directory', storage_path('app/private-backups'));
    }

    private function ensureMysql(): void
    {
        if (config('database.default') !== 'mysql') {
            throw new RuntimeException('النسخ والاستعادة التلقائية مهيأة حاليًا لقواعد MySQL فقط.');
        }
    }

    private function databaseName(): string
    {
        $database = (string) config('database.connections.mysql.database');
        if ($database === '') {
            throw new RuntimeException('اسم قاعدة البيانات غير مضبوط.');
        }

        return $database;
    }

    private function mysqlConnectionArguments(string $binary): array
    {
        $connection = config('database.connections.mysql');
        $arguments = [
            $binary,
            '--host='.(string) ($connection['host'] ?? '127.0.0.1'),
            '--port='.(string) ($connection['port'] ?? '3306'),
            '--user='.(string) ($connection['username'] ?? 'root'),
        ];

        if (! empty($connection['unix_socket'])) {
            $arguments[] = '--socket='.$connection['unix_socket'];
        }

        return $arguments;
    }

    private function mysqlEnvironment(): array
    {
        return ['MYSQL_PWD' => (string) config('database.connections.mysql.password')];
    }
}
