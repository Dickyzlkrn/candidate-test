<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use App\Services\SupplierExportService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SupplierExportController extends Controller
{
    public function download(Request $request, Supplier $supplier, SupplierExportService $exportService): StreamedResponse
    {
        $this->authorize('view', $supplier);

        $format = strtolower((string) $request->query('format', 'json'));

        abort_unless(in_array($format, ['json', 'csv'], true), 404);

        if ($format === 'csv') {
            $fileName = str($supplier->name)->slug()->append('-export.csv')->value();
            $headers = $exportService->csvHeaders();
            $rows = $exportService->toCsvRows($supplier);

            return response()->streamDownload(function () use ($headers, $rows): void {
                $handle = fopen('php://output', 'wb');

                fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));
                fputcsv($handle, $headers);

                foreach ($rows as $row) {
                    fputcsv($handle, array_map(
                        fn ($header) => $row[$header],
                        $headers
                    ));
                }

                fclose($handle);
            }, $fileName, [
                'Content-Type' => 'text/csv; charset=UTF-8',
            ]);
        }

        $payload = $exportService->toArray($supplier);
        $fileName = str($supplier->name)->slug()->append('-export.json')->value();

        return response()->streamDownload(function () use ($payload): void {
            echo json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        }, $fileName, [
            'Content-Type' => 'application/json',
        ]);
    }
}
