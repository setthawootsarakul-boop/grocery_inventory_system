<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Imports\ProductImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\File;

class ImportProducts extends Command
{
    protected $signature = 'import:products';
    protected $description = 'Import products from public/Excel/Product-List.xlsx';

    public function handle()
    {
        $filePath = public_path('Excel/Product-List.xlsx');

        if (!File::exists($filePath)) {
            $this->error("File not found at: " . $filePath);
            return 1;
        }

        $this->info("Importing products from {$filePath}...");

        $import = new ProductImport();
        Excel::import($import, $filePath);

        $stats = $import->getStats();
        $this->info("Categories created/found: " . ($stats['category_created'] ?: '0'));
        $this->info("Products successfully imported: " . $stats['product_created']);
        $this->info("Products skipped (already exist): " . $stats['skipped']);

        return 0;
    }
}
