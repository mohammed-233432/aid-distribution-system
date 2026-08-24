<?php

return [
    'enabled' => env('BACKUP_ENABLED', true),
    'directory' => env('BACKUP_DIRECTORY', storage_path('app/private-backups')),
    'schedule_time' => env('BACKUP_SCHEDULE_TIME', '02:00'),
    'keep' => (int) env('BACKUP_KEEP', 30),
    'timeout' => (int) env('BACKUP_TIMEOUT', 600),
    'retry_after_minutes' => (int) env('BACKUP_RETRY_AFTER_MINUTES', 30),
    'dump_binary' => env('MYSQL_DUMP_BINARY', 'mysqldump'),
    'client_binary' => env('MYSQL_CLIENT_BINARY', 'mysql'),
];
