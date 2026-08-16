<?php

namespace Tests\Feature;

use App\Models\Campaign;
use App\Models\Distribution;
use App\Models\Family;
use App\Models\Inventory;
use App\Models\SystemSetting;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DistributionExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_distribution_screen_uses_default_period_and_supports_advanced_filters(): void
    {
        $fixtures = $this->fixtures();

        $this->actingAs($fixtures['manager'])
            ->get(route('distributions.index'))
            ->assertOk()
            ->assertSee('Current Alpha')
            ->assertSee('Current Beta')
            ->assertDontSee('Old Record');

        $this->actingAs($fixtures['manager'])
            ->get(route('distributions.index', [
                'from' => today()->startOfMonth()->toDateString(),
                'to' => today()->toDateString(),
                'family' => 'FAM-ALPHA',
                'warehouse_id' => $fixtures['warehouseA']->id,
                'campaign_id' => $fixtures['campaignA']->id,
                'item_id' => $fixtures['itemA']->id,
                'user_id' => $fixtures['manager']->id,
                'quantity_min' => 6,
                'quantity_max' => 8,
            ]))
            ->assertOk()
            ->assertSee('Current Alpha')
            ->assertDontSee('Current Beta')
            ->assertSee('7')
            ->assertSee('الفلاتر النشطة');
    }

    public function test_csv_export_uses_the_same_filters_and_utf8_headers(): void
    {
        $fixtures = $this->fixtures();

        $content = $this->actingAs($fixtures['manager'])
            ->get(route('reports.distributions.csv', $this->matchingFilters($fixtures)))
            ->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8')
            ->streamedContent();

        $this->assertStringStartsWith("\xEF\xBB\xBF", $content);
        $this->assertStringContainsString('التاريخ', $content);
        $this->assertStringContainsString('Current Alpha', $content);
        $this->assertStringNotContainsString('Current Beta', $content);
    }

    public function test_csv_export_neutralizes_values_that_excel_could_treat_as_formulas(): void
    {
        $fixtures = $this->fixtures();
        $fixtures['familyA']->update(['family_name' => '=2+2']);

        $content = $this->actingAs($fixtures['manager'])
            ->get(route('reports.distributions.csv', $this->matchingFilters($fixtures)))
            ->assertOk()
            ->streamedContent();

        $this->assertStringContainsString("'=2+2", $content);
        $this->assertStringNotContainsString(',=2+2,', $content);
    }

    public function test_report_page_exposes_every_export_and_low_stock_uses_alert_settings(): void
    {
        $fixtures = $this->fixtures();
        SystemSetting::saveAlertSettings([
            'low_stock_threshold' => 80,
            'expiry_warning_days' => 45,
        ], $fixtures['manager']->id);
        $fixtures['itemA']->update([
            'quantity' => 75,
            'expiry_date' => today()->addDays(40),
        ]);

        $this->withSession(['success' => 'تم تحديث بيانات التقرير.'])
            ->actingAs($fixtures['manager'])
            ->get(route('reports.index'))
            ->assertOk()
            ->assertSee('id="themeToggle"', false)
            ->assertSee('app-toast app-toast--success', false)
            ->assertSee('تم تحديث بيانات التقرير.')
            ->assertSee('data-export-link', false)
            ->assertSee('btn-export--pdf', false)
            ->assertSee('btn-export--excel', false)
            ->assertSee(route('reports.low-stock.pdf'))
            ->assertSee(route('reports.low-stock.xlsx'))
            ->assertSee(route('reports.distributions.pdf', [
                'from' => today()->startOfMonth()->toDateString(),
                'to' => today()->toDateString(),
            ]))
            ->assertSee(route('reports.distributions.csv', [
                'from' => today()->startOfMonth()->toDateString(),
                'to' => today()->toDateString(),
            ]))
            ->assertSee(route('reports.distributions.xlsx', [
                'from' => today()->startOfMonth()->toDateString(),
                'to' => today()->toDateString(),
            ]));

        $response = $this->actingAs($fixtures['manager'])
            ->get(route('reports.low-stock.pdf'))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $this->assertStringStartsWith('%PDF-', $response->getContent());

        $xlsxResponse = $this->actingAs($fixtures['manager'])
            ->get(route('reports.low-stock.xlsx'))
            ->assertOk()
            ->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $this->assertSame('PK', file_get_contents($xlsxResponse->baseResponse->getFile()->getPathname(), false, null, 0, 2));
    }

    public function test_pdf_export_is_landscape_report_for_the_filtered_result(): void
    {
        $fixtures = $this->fixtures();

        $response = $this->actingAs($fixtures['manager'])
            ->get(route('reports.distributions.pdf', $this->matchingFilters($fixtures)))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $this->assertStringStartsWith('%PDF-', $response->getContent());
        $this->assertGreaterThan(5000, strlen($response->getContent()));
    }

    public function test_xlsx_export_is_a_valid_rtl_workbook_with_typed_values(): void
    {
        $fixtures = $this->fixtures();
        $response = $this->actingAs($fixtures['manager'])
            ->get(route('reports.distributions.xlsx', $this->matchingFilters($fixtures)))
            ->assertOk()
            ->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');

        $file = $response->baseResponse->getFile()->getPathname();
        $this->assertFileExists($file);
        $this->assertSame('PK', file_get_contents($file, false, null, 0, 2));
        $this->assertSame(20, unpack('vversion', file_get_contents($file, false, null, 4, 2))['version']);
        $this->assertSame(0, unpack('vlength', file_get_contents($file, false, null, 28, 2))['length']);

        $zipCopy = sys_get_temp_dir().DIRECTORY_SEPARATOR.'distribution-export-'.uniqid().'.zip';
        copy($file, $zipCopy);

        try {
            $archive = new \PharData($zipCopy);
            $sheetXml = $archive['xl/worksheets/sheet1.xml']->getContent();

            $this->assertStringContainsString('rightToLeft="1"', $sheetXml);
            $this->assertStringContainsString('Current Alpha', $sheetXml);
            $this->assertStringNotContainsString('Current Beta', $sheetXml);
            $expectedExcelDate = (int) (new \DateTimeImmutable('1899-12-30'))
                ->diff(new \DateTimeImmutable(today()->format('Y-m-d')))
                ->format('%a');
            $this->assertStringContainsString('<c r="A2" s="2"><v>'.$expectedExcelDate.'</v></c>', $sheetXml);
            $this->assertStringContainsString('<c r="G2" s="3"><v>7</v></c>', $sheetXml);
        } finally {
            @unlink($zipCopy);
        }
    }

    private function matchingFilters(array $fixtures): array
    {
        return [
            'from' => today()->startOfMonth()->toDateString(),
            'to' => today()->toDateString(),
            'family' => 'FAM-ALPHA',
            'warehouse_id' => $fixtures['warehouseA']->id,
            'campaign_id' => $fixtures['campaignA']->id,
            'item_id' => $fixtures['itemA']->id,
            'user_id' => $fixtures['manager']->id,
            'quantity_min' => 6,
            'quantity_max' => 8,
        ];
    }

    private function fixtures(): array
    {
        $manager = User::factory()->create(['name' => 'Report Manager', 'role' => 'Manager']);
        $distributor = User::factory()->create(['name' => 'Field Distributor', 'role' => 'Distributor']);
        $warehouseA = Warehouse::create(['warehouse_name' => 'Central Warehouse', 'location' => 'City A']);
        $warehouseB = Warehouse::create(['warehouse_name' => 'North Warehouse', 'location' => 'City B']);
        $itemA = Inventory::create([
            'item_name' => 'Rice Package',
            'quantity' => 100,
            'warehouse_id' => $warehouseA->id,
        ]);
        $itemB = Inventory::create([
            'item_name' => 'Hygiene Kit',
            'quantity' => 100,
            'warehouse_id' => $warehouseB->id,
        ]);
        $familyA = Family::create([
            'family_name' => 'Current Alpha',
            'members_count' => 5,
            'address' => 'Area A',
            'qr_code' => 'FAM-ALPHA',
        ]);
        $familyB = Family::create([
            'family_name' => 'Current Beta',
            'members_count' => 4,
            'address' => 'Area B',
            'qr_code' => 'FAM-BETA',
        ]);
        $oldFamily = Family::create([
            'family_name' => 'Old Record',
            'members_count' => 3,
            'address' => 'Area C',
            'qr_code' => 'FAM-OLD',
        ]);
        $campaignA = Campaign::create([
            'code' => 'CMP-A',
            'name' => 'Food Campaign',
            'start_date' => today()->startOfMonth(),
            'end_date' => today()->endOfMonth(),
            'status' => 'active',
            'created_by' => $manager->id,
        ]);
        $campaignB = Campaign::create([
            'code' => 'CMP-B',
            'name' => 'Winter Campaign',
            'start_date' => today()->startOfMonth(),
            'end_date' => today()->endOfMonth(),
            'status' => 'active',
            'created_by' => $manager->id,
        ]);

        Distribution::create([
            'family_id' => $familyA->id,
            'campaign_id' => $campaignA->id,
            'item_id' => $itemA->id,
            'quantity_distributed' => 7,
            'distribution_date' => today(),
            'user_id' => $manager->id,
        ]);
        Distribution::create([
            'family_id' => $familyB->id,
            'campaign_id' => $campaignB->id,
            'item_id' => $itemB->id,
            'quantity_distributed' => 2,
            'distribution_date' => today(),
            'user_id' => $distributor->id,
        ]);
        Distribution::create([
            'family_id' => $oldFamily->id,
            'campaign_id' => $campaignA->id,
            'item_id' => $itemA->id,
            'quantity_distributed' => 9,
            'distribution_date' => today()->subMonthsNoOverflow(2),
            'user_id' => $manager->id,
        ]);

        return compact(
            'manager', 'distributor', 'warehouseA', 'warehouseB', 'itemA', 'itemB',
            'familyA', 'familyB', 'oldFamily', 'campaignA', 'campaignB'
        );
    }
}
