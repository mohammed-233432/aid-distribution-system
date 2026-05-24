<?php

namespace App\Http\Controllers;

use App\Models\Distribution;
use App\Models\Inventory;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $from = $request->input('from', now()->startOfMonth()->format('Y-m-d'));
        $to = $request->input('to', now()->format('Y-m-d'));

        $distributions = Distribution::with(['family', 'item.warehouse', 'user'])
            ->whereBetween('distribution_date', [$from, $to])
            ->latest('distribution_date')
            ->paginate(20)
            ->withQueryString();

        $summary = [
            'count' => Distribution::whereBetween('distribution_date', [$from, $to])->count(),
            'total_qty' => Distribution::whereBetween('distribution_date', [$from, $to])->sum('quantity_distributed'),
        ];

        return view('reports.index', compact('distributions', 'from', 'to', 'summary'));
    }

    public function exportDistributionsCsv(Request $request): StreamedResponse
    {
        $from = $request->input('from', now()->startOfMonth()->format('Y-m-d'));
        $to = $request->input('to', now()->format('Y-m-d'));

        $rows = Distribution::with(['family', 'item.warehouse', 'user'])
            ->whereBetween('distribution_date', [$from, $to])
            ->orderBy('distribution_date')
            ->get();

        return $this->csvDownload("distributions_{$from}_{$to}.csv", [
            ['التاريخ', 'العائلة', 'رمز QR', 'الصنف', 'المخزن', 'الكمية', 'المسجّل'],
            ...$rows->map(fn ($d) => [
                $d->distribution_date->format('Y-m-d'),
                $d->family->family_name,
                $d->family->qr_code,
                $d->item->item_name,
                $d->item->warehouse->warehouse_name,
                $d->quantity_distributed,
                $d->user->name ?? '',
            ]),
        ]);
    }

    public function exportInventoryCsv(): StreamedResponse
    {
        $rows = Inventory::with('warehouse')->orderBy('item_name')->get();

        return $this->csvDownload('inventory_'.date('Y-m-d').'.csv', [
            ['الصنف', 'المخزن', 'الكمية', 'تاريخ الانتهاء'],
            ...$rows->map(fn ($i) => [
                $i->item_name,
                $i->warehouse->warehouse_name,
                $i->quantity,
                $i->expiry_date?->format('Y-m-d') ?? '',
            ]),
        ]);
    }

    public function pdfLowStock(): Response
    {
        $items = Inventory::with('warehouse')
            ->where('quantity', '<', 50)
            ->orderBy('quantity')
            ->get();

        $expiring = Inventory::with('warehouse')
            ->whereNotNull('expiry_date')
            ->where('expiry_date', '<=', now()->addDays(config('aid.expiry_warning_days', 30)))
            ->where('expiry_date', '>=', now()->startOfDay())
            ->orderBy('expiry_date')
            ->get();

        $pdf = Pdf::loadView('reports.pdf-stock', compact('items', 'expiring'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('stock_report_'.date('Y-m-d').'.pdf');
    }

    public function pdfDistributions(Request $request): Response
    {
        $from = $request->input('from', now()->startOfMonth()->format('Y-m-d'));
        $to = $request->input('to', now()->format('Y-m-d'));

        $distributions = Distribution::with(['family', 'item.warehouse', 'user'])
            ->whereBetween('distribution_date', [$from, $to])
            ->orderBy('distribution_date')
            ->get();

        $pdf = Pdf::loadView('reports.pdf-distributions', [
            'distributions' => $distributions,
            'from' => Carbon::parse($from),
            'to' => Carbon::parse($to),
        ])->setPaper('a4', 'portrait');

        return $pdf->download("distributions_{$from}_{$to}.pdf");
    }

  /**
     * @param  array<int, array<int, mixed>>  $rows
     */
    private function csvDownload(string $filename, array $rows): StreamedResponse
    {
        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));
            foreach ($rows as $row) {
                fputcsv($out, $row);
            }
            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
