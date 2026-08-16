<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\DatabaseBackupService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Tests\TestCase;

class BackupManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_manager_can_open_backup_center(): void
    {
        $manager = User::factory()->create(['role' => 'Manager']);
        $storekeeper = User::factory()->create(['role' => 'Storekeeper']);
        $service = Mockery::mock(DatabaseBackupService::class);
        $service->shouldReceive('all')->once()->andReturn([]);
        $this->app->instance(DatabaseBackupService::class, $service);

        $this->actingAs($manager)->get(route('backups.index'))
            ->assertOk()
            ->assertSee('النسخ الاحتياطي لقاعدة البيانات')
            ->assertSee('إنشاء نسخة الآن');

        $this->actingAs($storekeeper)->get(route('backups.index'))->assertForbidden();
    }

    public function test_manager_can_create_and_download_a_backup(): void
    {
        $manager = User::factory()->create(['role' => 'Manager']);
        $path = storage_path('framework/testing-backup.sql');
        file_put_contents($path, 'backup-content');

        $service = Mockery::mock(DatabaseBackupService::class);
        $service->shouldReceive('create')->once()->with('manual')->andReturn([
            'name' => 'database-manual.sql',
            'path' => $path,
            'size' => filesize($path),
            'created_at' => now(),
        ]);
        $service->shouldReceive('path')->once()->with('database-manual.sql')->andReturn($path);
        $this->app->instance(DatabaseBackupService::class, $service);

        try {
            $this->actingAs($manager)->post(route('backups.store'))
                ->assertRedirect(route('backups.index'));
            $this->assertDatabaseHas('audit_logs', ['event' => 'backup.created']);

            $this->actingAs($manager)->get(route('backups.download', 'database-manual.sql'))
                ->assertOk()
                ->assertDownload('testing-backup.sql');
        } finally {
            @unlink($path);
        }
    }

    public function test_backup_restore_requires_confirmation_and_current_password(): void
    {
        $manager = User::factory()->create([
            'role' => 'Manager',
            'password' => bcrypt('CorrectPassword123!'),
        ]);
        $service = Mockery::mock(DatabaseBackupService::class);
        $service->shouldReceive('restore')->never();
        $this->app->instance(DatabaseBackupService::class, $service);

        $this->actingAs($manager)->post(route('backups.restore', 'database.sql'), [
            'confirmation' => 'لا',
            'password' => 'wrong',
        ])->assertSessionHasErrors(['confirmation', 'password']);
    }

    public function test_scheduled_backup_command_uses_the_backup_service(): void
    {
        $service = Mockery::mock(DatabaseBackupService::class);
        $service->shouldReceive('create')->once()->with('automatic')->andReturn([
            'name' => 'database-automatic.sql',
            'path' => 'database-automatic.sql',
            'size' => 1024,
            'created_at' => now(),
        ]);
        $this->app->instance(DatabaseBackupService::class, $service);

        $this->artisan('backup:database')->assertSuccessful();
    }
}
