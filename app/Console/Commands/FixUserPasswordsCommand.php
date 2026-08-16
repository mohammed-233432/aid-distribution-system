<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class FixUserPasswordsCommand extends Command
{
    protected $signature = 'aid:fix-passwords {--password=password : كلمة المرور الجديدة للمستخدمين غير المشفّرين}';

    protected $description = 'إعادة تشفير كلمات المرور المخزّنة كنص عادي (Bcrypt)';

    public function handle(): int
    {
        $password = $this->option('password');
        $fixed = 0;

        User::query()->each(function (User $user) use ($password, &$fixed) {
            $stored = $user->getRawOriginal('password');

            if (! is_string($stored) || ! Hash::isHashed($stored)) {
                $user->password = $password;
                $user->save();
                $fixed++;
                $this->line("تم إصلاح: {$user->email}");
            }
        });

        $this->info($fixed > 0 ? "تم تحديث {$fixed} مستخدم." : 'جميع كلمات المرور مشفّرة بالفعل.');

        return self::SUCCESS;
    }
}
