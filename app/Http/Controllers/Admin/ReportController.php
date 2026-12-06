<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('view-reports');

        [$from, $to] = $this->range($request);

        $base = Sale::query()->whereBetween('created_at', [$from, $to]);

        $totalSales = (clone $base)->sum('total');
        $salesCount = (clone $base)->count();

        $byPayment = (clone $base)
            ->selectRaw('payment_method, COUNT(*) as cnt, SUM(total) as total')
            ->groupBy('payment_method')
            ->get();

        $sales = (clone $base)
            ->with('user')
            ->withCount('items')
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.reports.index', [
            'sales'      => $sales,
            'totalSales' => $totalSales,
            'salesCount' => $salesCount,
            'byPayment'  => $byPayment,
            'from'       => $from->toDateString(),
            'to'         => $to->toDateString(),
        ]);
    }

    public function export(Request $request)
    {
        Gate::authorize('view-reports');

        [$from, $to] = $this->range($request);

        $filename = 'sales-' . $from->toDateString() . '_to_' . $to->toDateString() . '.csv';

        return response()->streamDownload(function () use ($from, $to) {
            $out = fopen('php://output', 'w');

            fputcsv($out, ['Invoice', 'Date', 'Customer', 'Staff', 'Payment', 'Total'], ',', '"', '');

            Sale::with('user')
                ->whereBetween('created_at', [$from, $to])
                ->orderBy('id')
                ->chunk(200, function ($sales) use ($out) {
                    foreach ($sales as $sale) {
                        fputcsv($out, [
                            $sale->invoice_no,
                            $sale->created_at->format('Y-m-d H:i'),
                            $this->safeCell($sale->customer_name ?? 'Walk-in'),
                            $this->safeCell($sale->user->name ?? '-'),
                            $sale->payment_method,
                            $sale->total,
                        ], ',', '"', '');
                    }
                });

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    private function range(Request $request): array
    {
        $request->validate([
            'from' => ['nullable', 'date'],
            'to'   => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $from = $request->filled('from')
            ? Carbon::parse($request->input('from'))->startOfDay()
            : now()->subDays(29)->startOfDay();

        $to = $request->filled('to')
            ? Carbon::parse($request->input('to'))->endOfDay()
            : now()->endOfDay();

        return [$from, $to];
    }

    // CSV injection se bachat: =, +, -, @ se shuru hone wale text ke aage ' laga do
    private function safeCell(string $value): string
    {
        return preg_match('/^[=+\-@]/', $value) ? "'" . $value : $value;
    }
}