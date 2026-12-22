<?php

namespace App\Shared\Services;

use Symfony\Component\HttpFoundation\StreamedResponse;

class CsvExportService
{
    /**
     * Mengekspor data ke file CSV dengan UTF-8 BOM agar kompatibel dengan Microsoft Excel.
     *
     * @param  list<string>  $headers
     * @param  iterable<int, list<int|float|string|null>>  $rows
     */
    public function streamDownload(string $filename, array $headers, iterable $rows): StreamedResponse
    {
        return response()->streamDownload(function () use ($headers, $rows): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            // UTF-8 BOM agar Excel langsung mengenali karakter UTF-8 dengan benar
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, $headers);

            foreach ($rows as $row) {
                fputcsv($handle, $row);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
