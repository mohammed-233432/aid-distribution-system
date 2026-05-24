<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class ResetAllPasswordsCommand extends Command
{
    protected $signature = 'aid:reset-passwords {password=password}';

    protected $description = 'إعادة تعيين كلمة مرور جميع المستخدمين';

    public function handle(): int
    {
        $password = $this->argument('password');

        User::query()->each(function (User $user) use ($password) {
            $user->password = $password;
            $user->save();
            $this->line("{$user->email}");
        });

        $this->info('تم تعيين كلمة المرور لجميع المستخدمين.');

        return self::SUCCESS;
    }
}
