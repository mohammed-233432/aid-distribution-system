<?php

namespace App\Console\Commands;

use App\Services\PdfExport;
use Illuminate\Console\Command;

class GenerateAnalysisPdfCommand extends Command
{
    protected $signature = 'pdf:analysis {--output= : Absolute or relative path for the PDF file}';

    protected $description = 'Generate the full project analysis PDF (Arabic RTL)';

    public function handle(): int
    {
        $output = $this->option('output')
            ?? base_path('AidDistribution-Analysis.pdf');

        if (! str_starts_with($output, DIRECTORY_SEPARATOR) && ! preg_match('/^[A-Za-z]:\\\\/', $output)) {
            $output = base_path($output);
        }

        PdfExport::save('reports.pdf-project-analysis', [], $output);

        $this->info("PDF created: {$output}");

        return self::SUCCESS;
    }
}
