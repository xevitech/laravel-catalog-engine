<?php

namespace App\Http\Controllers;

// use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\ProductUpsertService;
use League\Csv\Reader;
use League\Csv\Statement;

class ProductImportController extends Controller
{
    public function __construct(private ProductUpsertService $service) {}

    public function import(Request $request)
    {
        $request->validate(['file' => 'required|file|mimes:csv,txt']);
        $file = $request->file('file');

        $csv = Reader::createFromPath($file->getRealPath(), 'r');
        $csv->setHeaderOffset(0);
        $stmt = (new Statement())->offset(0);
        $records = $stmt->process($csv);

        $summary = ['total' => 0, 'created' => 0, 'updated' => 0, 'invalid' => 0, 'duplicates' => 0];
        $seen = [];

        foreach ($records as $row) {
            $summary['total']++;
            if (isset($seen[$row['sku']])) {
                $summary['duplicates']++;
                continue;
            }
            $seen[$row['sku']] = true;

            $result = $this->service->upsert($row);
            $summary[$result['status']]++;
        }

        return response()->json($summary);
    }
}
