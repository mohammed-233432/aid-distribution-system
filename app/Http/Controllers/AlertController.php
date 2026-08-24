<?php

namespace App\Http\Controllers;

use App\Models\SystemSetting;
use App\Models\Warehouse;
use App\Services\AlertCenterService;
use App\Services\AuditTrail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

class AlertController extends Controller
{
    public function index(Request $request, AlertCenterService $center): View
    {
        $allAlerts = $center->alerts();
        $alerts = $allAlerts
            ->when($request->filled('severity'), fn ($items) => $items->where('severity', $request->string('severity')->toString()))
            ->when($request->filled('type'), fn ($items) => $items->where('type', $request->string('type')->toString()))
            ->when($request->filled('warehouse_id'), fn ($items) => $items->where('warehouseId', $request->integer('warehouse_id')))
            ->when($request->filled('search'), function ($items) use ($request) {
                $search = mb_strtolower(trim($request->string('search')->toString()));

                return $items->filter(fn ($alert) => str_contains(mb_strtolower(
                    $alert['title'].' '.$alert['description'].' '.$alert['subject'].' '.($alert['location'] ?? '')
                ), $search));
            })
            ->values();

        $perPage = 12;
        $page = LengthAwarePaginator::resolveCurrentPage();
        $paginated = new LengthAwarePaginator(
            $alerts->forPage($page, $perPage)->values(),
            $alerts->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()],
        );

        return view('alerts.index', [
            'alerts' => $paginated,
            'summary' => $center->summary($allAlerts),
            'settings' => $center->settings(),
            'types' => AlertCenterService::TYPES,
            'severities' => AlertCenterService::SEVERITIES,
            'warehouses' => Warehouse::active()->orderBy('warehouse_name')->get(['id', 'warehouse_name']),
        ]);
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('alerts.settings'), 403);
        $validated = $request->validate([
            'low_stock_threshold' => ['required', 'integer', 'min:1', 'max:1000000'],
            'expiry_warning_days' => ['required', 'integer', 'min:1', 'max:365'],
            'transfer_overdue_grace_days' => ['required', 'integer', 'min:0', 'max:30'],
            'stock_count_review_days' => ['required', 'integer', 'min:0', 'max:30'],
            'stale_transfer_draft_days' => ['required', 'integer', 'min:1', 'max:90'],
        ]);

        SystemSetting::saveAlertSettings($validated, $request->user()->id);
        AuditTrail::log('alert_settings.updated', null, $validated);

        return redirect()->route('alerts.index')->with('success', 'تم حفظ إعدادات التنبيهات وتحديث النتائج مباشرة.');
    }
}
