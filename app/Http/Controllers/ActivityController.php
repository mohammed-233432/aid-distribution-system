<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityController extends Controller
{
    public function index(Request $request): View
    {
        $dates = $request->validate([
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d'],
        ]);
        $from = $dates['from'] ?? null;
        $to = $dates['to'] ?? null;
        if ($from && $to && $from > $to) {
            [$from, $to] = [$to, $from];
        }

        $movements = StockMovement::with(['inventory.warehouse', 'user'])->latest();
        $audits = AuditLog::with('user')->latest();
        foreach ([[$from, '>='], [$to, '<=']] as [$date, $operator]) {
            if (! $date) {
                continue;
            }
            $movements->whereDate('created_at', $operator, $date);
            $audits->whereDate('created_at', $operator, $date);
        }

        return view('activity.index', [
            'movements' => $movements->paginate(8, ['*'], 'movements_page')->withQueryString(),
            'audits' => $audits->paginate(6, ['*'], 'audits_page')->withQueryString(),
        ]);
    }
}
