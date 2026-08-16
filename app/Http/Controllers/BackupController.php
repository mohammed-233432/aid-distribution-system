<?php

namespace App\Http\Controllers;

use App\Services\AuditTrail;
use App\Services\DatabaseBackupService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use RuntimeException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class BackupController extends Controller
{
    public function index(DatabaseBackupService $backups): View
    {
        return view('backups.index', [
            'backups' => $backups->all(),
            'scheduleTime' => config('backup.schedule_time'),
            'keep' => config('backup.keep'),
        ]);
    }

    public function store(DatabaseBackupService $backups): RedirectResponse
    {
        try {
            $backup = $backups->create('manual');
            AuditTrail::log('backup.created', null, ['filename' => $backup['name'], 'size' => $backup['size']]);

            return redirect()->route('backups.index')->with('success', 'تم إنشاء النسخة الاحتياطية بنجاح.');
        } catch (RuntimeException $exception) {
            return redirect()->route('backups.index')->with('error', $exception->getMessage());
        }
    }

    public function download(string $filename, DatabaseBackupService $backups): BinaryFileResponse
    {
        $path = $backups->path($filename);

        return response()->download($path, basename($path), ['Content-Type' => 'application/sql']);
    }

    public function destroy(string $filename, DatabaseBackupService $backups): RedirectResponse
    {
        try {
            $backups->delete($filename);
            AuditTrail::log('backup.deleted', null, ['filename' => $filename]);

            return redirect()->route('backups.index')->with('success', 'تم حذف النسخة الاحتياطية.');
        } catch (RuntimeException $exception) {
            return redirect()->route('backups.index')->with('error', $exception->getMessage());
        }
    }

    public function restore(Request $request, string $filename, DatabaseBackupService $backups): RedirectResponse
    {
        $request->validate([
            'confirmation' => ['required', 'in:استعادة'],
            'password' => ['required', 'current_password'],
        ]);

        AuditTrail::log('backup.restore_started', null, ['filename' => $filename]);
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        try {
            $safetyBackup = $backups->restore($filename);

            return redirect()->route('login')->with(
                'success',
                'تمت استعادة قاعدة البيانات. أنشئت نسخة أمان قبل العملية باسم '.$safetyBackup['name'].'. سجل الدخول من جديد.'
            );
        } catch (RuntimeException $exception) {
            return redirect()->route('backups.index')->with('error', $exception->getMessage());
        }
    }
}
