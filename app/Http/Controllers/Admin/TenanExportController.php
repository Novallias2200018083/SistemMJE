<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\Tenant;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TenanExportController extends Controller
{
    /**
     * Mencegah CSV formula injection (Excel/Sheets) dan melakukan escaping standar via fputcsv.
     */
    private function sanitizeCsvCell(mixed $value): string
    {
        $str = (string) ($value ?? '');
        if ($str !== '' && in_array($str[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'" . $str;
        }
        return $str;
    }

    private function streamCsv(string $filename, array $headers, iterable $rows): StreamedResponse
    {
        return response()->streamDownload(function () use ($headers, $rows) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, $headers);
            foreach ($rows as $row) {
                fputcsv($handle, array_map([$this, 'sanitizeCsvCell'], $row));
            }
            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Export semua data tenant lengkap
     */
    public function complete(): StreamedResponse
    {
        $tenants = Tenant::all();
        $rows = $tenants->map(fn($tenant) => [
            $tenant->id,
            $tenant->tenant_name,
            $tenant->category,
            $tenant->target_day_1 ?? 0,
            $tenant->target_day_2 ?? 0,
            $tenant->target_day_3 ?? 0,
            ($tenant->target_day_1 ?? 0) + ($tenant->target_day_2 ?? 0) + ($tenant->target_day_3 ?? 0),
            $tenant->created_at,
        ]);

        return $this->streamCsv(
            'tenants_complete.csv',
            ['ID', 'Nama Tenant', 'Kategori', 'Target Hari 1', 'Target Hari 2', 'Target Hari 3', 'Total Target', 'Created At'],
            $rows
        );
    }

    /**
     * Export data penjualan tenant
     */
    public function sales(): StreamedResponse
    {
        $sales = Sale::with('tenant')->get();
        $rows = $sales->map(fn($sale) => [
            $sale->id,
            $sale->tenant_id,
            $sale->tenant?->tenant_name ?? '-',
            $sale->amount,
            $sale->sale_date,
            $sale->created_at,
        ]);

        return $this->streamCsv(
            'tenants_sales.csv',
            ['ID', 'ID Tenant', 'Nama Tenant', 'Amount', 'Sale Date', 'Created At'],
            $rows
        );
    }

    /**
     * Export distribusi tenant per kategori
     */
    public function categories(): StreamedResponse
    {
        $categories = Tenant::select('category', DB::raw('count(*) as total'))
            ->groupBy('category')
            ->get();

        $rows = $categories->map(fn($cat) => [
            $cat->category,
            $cat->total,
        ]);

        return $this->streamCsv('tenants_categories.csv', ['Kategori', 'Total Tenant'], $rows);
    }

    /**
     * Export penjualan harian semua tenant
     */
    public function daily(): StreamedResponse
    {
        $dailySales = Sale::select('sale_date', DB::raw('SUM(amount) as total_amount'))
            ->groupBy('sale_date')
            ->orderBy('sale_date')
            ->get();

        $rows = $dailySales->map(fn($row) => [
            $row->sale_date,
            $row->total_amount,
        ]);

        return $this->streamCsv('tenants_daily_sales.csv', ['Tanggal', 'Total Penjualan'], $rows);
    }

    /**
     * Export ringkasan total penjualan per tenant
     */
    public function summary(): StreamedResponse
    {
        $summary = Sale::select('tenant_id', DB::raw('SUM(amount) as total_sales'))
            ->groupBy('tenant_id')
            ->with('tenant')
            ->get();

        $rows = $summary->map(fn($row) => [
            $row->tenant_id,
            $row->tenant?->tenant_name ?? '-',
            $row->total_sales,
        ]);

        return $this->streamCsv('tenants_summary.csv', ['ID Tenant', 'Nama Tenant', 'Total Penjualan'], $rows);
    }
}
