<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Inventory;
use App\Models\SystemSetting;
use App\Models\User;
use App\Models\Warehouse;
use App\Services\DistributionFilterService;
use App\Services\PdfExport;
use App\Services\XlsxExport;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    private const PDF_ROW_LIMIT = 500;

    public function index(Request $request, DistributionFilterService $filterService): View
    {
        $filters = $filterService->values($request);
        $from = $filters['from'];
        $to = $filters['to'];
        $distributions = $filterService->query($filters, $request->user())
            ->latest('distribution_date')
            ->latest('id')
            ->paginate(config('aid.pagination_per_page', 8))
            ->withQueryString();
        $distributionSummary = $filterService->summary($filters, $request->user());
        $summary = [
            'count' => $distributionSummary['count'],
            'total_qty' => $distributionSummary['quantity'],
        ];

        return view('reports.index', compact('distributions', 'from', 'to', 'summary'));
    }

    public function pdfLowStock(): Response
    {
        $settings = SystemSetting::alertSettings();
        $lowStockThreshold = $settings['low_stock_threshold'];
        $expiryWarningDays = $settings['expiry_warning_days'];

        $items = Inventory::inActiveWarehouse()->with('warehouse')
            ->where('quantity', '<=', $lowStockThreshold)
            ->orderBy('quantity')
            ->limit(self::PDF_ROW_LIMIT)
            ->get();

        $expiring = Inventory::inActiveWarehouse()->with('warehouse')
            ->whereNotNull('expiry_date')
            ->where('expiry_date', '<=', now()->addDays($expiryWarningDays))
            ->where('expiry_date', '>=', now()->startOfDay())
            ->orderBy('expiry_date')
            ->limit(self::PDF_ROW_LIMIT)
            ->get();

        return PdfExport::download(
            'reports.pdf-stock',
            compact('items', 'expiring', 'lowStockThreshold', 'expiryWarningDays'),
            'stock_report_'.date('Y-m-d').'.pdf'
        );
    }

    public function pdfDistributions(Request $request, DistributionFilterService $filterService): Response
    {
        $filters = $filterService->values($request);
        $summary = $filterService->summary($filters, $request->user());
        $distributions = $filterService->query($filters, $request->user())
            ->oldest('distribution_date')
            ->oldest('id')
            ->limit(self::PDF_ROW_LIMIT)
            ->get();

        return PdfExport::download(
            'reports.pdf-distributions',
            [
                'distributions' => $distributions,
                'from' => Carbon::parse($filters['from']),
                'to' => Carbon::parse($filters['to']),
                'summary' => $summary,
                'filterLabels' => $this->filterLabels($filters),
                'truncated' => $summary['count'] > self::PDF_ROW_LIMIT,
                'total' => $summary['count'],
                'limit' => self::PDF_ROW_LIMIT,
            ],
            "distributions_{$filters['from']}_{$filters['to']}.pdf",
            [
                'orientation' => 'L',
                'margin_left' => 9,
                'margin_right' => 9,
                'margin_top' => 9,
                'margin_bottom' => 13,
            ]
        );
    }

    public function csvDistributions(Request $request, DistributionFilterService $filterService): StreamedResponse
    {
        $filters = $filterService->values($request);

        $viewer = $request->user();

        return response()->streamDownload(function () use ($filters, $filterService, $viewer): void {
            $stream = fopen('php://output', 'wb');
            fwrite($stream, "\xEF\xBB\xBF");
            fputcsv($stream, $this->exportHeaders());

            $filterService->query($filters, $viewer)
                ->oldest('distribution_date')
                ->oldest('id')
                ->chunk(500, function ($rows) use ($stream): void {
                    foreach ($rows as $distribution) {
                        fputcsv($stream, $this->csvSafeRow($this->exportRow($distribution)));
                    }
                });

            fclose($stream);
        }, "distributions_{$filters['from']}_{$filters['to']}.csv", [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function xlsxDistributions(Request $request, DistributionFilterService $filterService): BinaryFileResponse
    {
        $filters = $filterService->values($request);
        $rows = $filterService->query($filters, $request->user())
            ->oldest('distribution_date')
            ->oldest('id')
            ->get()
            ->map(fn ($distribution) => $this->exportRow($distribution, true));

        return XlsxExport::download(
            $this->exportHeaders(),
            $rows,
            "distributions_{$filters['from']}_{$filters['to']}.xlsx",
            'التوزيعات'
        );
    }

    public function xlsxLowStock(): BinaryFileResponse
    {
        $settings = SystemSetting::alertSettings();
        $warningDate = today()->addDays($settings['expiry_warning_days']);
        $items = Inventory::inActiveWarehouse()->with('warehouse')
            ->where(function ($query) use ($settings, $warningDate) {
                $query->where('quantity', '<=', $settings['low_stock_threshold'])
                    ->orWhere(function ($query) use ($warningDate) {
                        $query->whereNotNull('expiry_date')->whereDate('expiry_date', '<=', $warningDate);
                    });
            })
            ->orderBy('quantity')
            ->get()
            ->map(function (Inventory $item) use ($settings, $warningDate) {
                $statuses = [];
                if ($item->quantity <= 0) {
                    $statuses[] = 'نافد';
                } elseif ($item->quantity <= $settings['low_stock_threshold']) {
                    $statuses[] = 'مخزون منخفض';
                }
                if ($item->expiry_date?->isBefore(today())) {
                    $statuses[] = 'منتهي الصلاحية';
                } elseif ($item->expiry_date?->lte($warningDate)) {
                    $statuses[] = 'قريب الانتهاء';
                }

                return [
                    $item->item_name,
                    $item->warehouse?->warehouse_name ?? '—',
                    (int) $item->quantity,
                    $item->expiry_date,
                    implode('، ', $statuses),
                ];
            });

        return XlsxExport::download(
            ['الصنف', 'المخزن', 'الكمية', 'تاريخ الانتهاء', 'الحالة'],
            $items,
            'stock_alerts_'.today()->format('Y-m-d').'.xlsx',
            'تنبيهات المخزون'
        );
    }

    private function exportHeaders(): array
    {
        return ['التاريخ', 'العائلة', 'رمز QR', 'الحملة', 'الصنف', 'المخزن', 'الكمية', 'الحالة', 'المسجل', 'الدور'];
    }

    private function exportRow($distribution, bool $typedDate = false): array
    {
        return [
            $typedDate ? $distribution->distribution_date : $distribution->distribution_date->format('Y-m-d'),
            $distribution->family->family_name,
            $distribution->family->qr_code,
            $distribution->campaign?->name ?? '—',
            $distribution->item->item_name,
            $distribution->item->warehouse->warehouse_name,
            (int) $distribution->quantity_distributed,
            $distribution->isCancelled() ? 'ملغي' : 'مكتمل',
            $distribution->user?->name ?? '—',
            $distribution->user?->roleLabel() ?? '—',
        ];
    }

    private function csvSafeRow(array $row): array
    {
        return array_map(function ($value) {
            if (is_string($value) && preg_match('/^[=+\-@]/u', $value)) {
                return "'".$value;
            }

            return $value;
        }, $row);
    }

    private function filterLabels(array $filters): array
    {
        $labels = [];

        if ($filters['search']) {
            $labels[] = 'بحث: '.$filters['search'];
        }
        if ($filters['family']) {
            $labels[] = 'العائلة أو QR: '.$filters['family'];
        }
        if ($filters['warehouse_id'] && $warehouse = Warehouse::find($filters['warehouse_id'])) {
            $labels[] = 'المخزن: '.$warehouse->warehouse_name;
        }
        if ($filters['campaign_id'] && $campaign = Campaign::withTrashed()->find($filters['campaign_id'])) {
            $labels[] = 'الحملة: '.$campaign->name;
        }
        if ($filters['item_id'] && $item = Inventory::find($filters['item_id'])) {
            $labels[] = 'الصنف: '.$item->item_name;
        }
        if ($filters['user_id'] && $user = User::find($filters['user_id'])) {
            $labels[] = 'المسجل: '.$user->name;
        }
        if ($filters['quantity_min'] !== null) {
            $labels[] = 'الكمية من: '.$filters['quantity_min'];
        }
        if ($filters['quantity_max'] !== null) {
            $labels[] = 'الكمية إلى: '.$filters['quantity_max'];
        }
        $labels[] = match ($filters['status']) {
            'cancelled' => 'الحالة: ملغية',
            'all' => 'الحالة: الكل',
            default => 'الحالة: مكتملة',
        };

        return $labels;
    }
}
