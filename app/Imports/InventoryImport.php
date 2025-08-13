<?php
namespace App\Imports;

use App\Models\Inventory;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;

class InventoryImport implements ToCollection, WithStartRow, SkipsEmptyRows, WithChunkReading, SkipsOnFailure
{
    use SkipsFailures;

    public int $created = 0;
    public int $updated = 0;
    public int $skipped = 0;

    public function startRow(): int { return 2; } // الصف الأول عناوين

    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            $frameNumber = $this->normalize((string)($row[0] ?? ''));
            $yearMonth   = $this->normalize((string)($row[1] ?? ''));
            $priceRaw    = $this->normalize((string)($row[2] ?? ''));
            $description = isset($row[3]) ? trim((string)$row[3]) : null;

            if ($frameNumber === '' || $yearMonth === '' || $priceRaw === '') { $this->skipped++; continue; }

            [$year, $month] = $this->parseYearMonth($yearMonth); // "22-11" → ["22","11"]
            if ($year === null || $month === null) { $this->skipped++; continue; }

            $code = "{$frameNumber}-{$month}-{$year}";
            $purchasePrice = $this->toFloat($priceRaw);

            $data = [
                'code'           => $code,
                'description'    => $description,
                'purchase_price' => $purchasePrice,
                'quantity'       => 1,
            ];

            $item = Inventory::updateOrCreate(['code' => $code], $data);
            $item->wasRecentlyCreated ? $this->created++ : $this->updated++;
        }
    }

    private function normalize(string $v): string {
        $e = ['٠','١','٢','٣','٤','٥','٦','٧','٨','٩','،'];
        $w = ['0','1','2','3','4','5','6','7','8','9',','];
        return trim(str_replace($e, $w, $v));
    }

    private function toFloat(string $v): float {
        $v = str_replace([' ', '،'], ['', ','], $v);
        $v = str_replace(',', '.', $v);
        return (float)$v;
    }

    private function parseYearMonth(string $ym): array {
        $ym = str_replace([' ', '–', '—', 'ـ'], '-', $ym);
        $parts = preg_split('/[-\/]/', $ym);
        if (count($parts) < 2) return [null, null];
        $y = ltrim($parts[0], '0'); $m = ltrim($parts[1], '0');
        if ($y === '' || $m === '') return [null, null];
        $mi = (int)$m; if ($mi < 1 || $mi > 12) return [null, null];
        return [$y, (string)$mi]; // "22","11"
    }

    public function chunkSize(): int { return 1000; }
}
