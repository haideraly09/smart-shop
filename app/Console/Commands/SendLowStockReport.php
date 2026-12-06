<?php

namespace App\Console\Commands;

use App\Mail\LowStockReport;
use App\Models\Product;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendLowStockReport extends Command
{
    protected $signature = 'report:low-stock';

    protected $description = 'Low stock products ki report admins ko email karta hai';

    public function handle(): int
    {
        $products = Product::lowStock()
            ->with('supplier:id,name')
            ->orderBy('quantity')
            ->get();

        if ($products->isEmpty()) {
            $this->info('Koi low stock product nahi, email nahi bheji.');
            return self::SUCCESS;
        }

        $admins = User::where('role', 'admin')->get();

        foreach ($admins as $admin) {
            Mail::to($admin->email)->queue(new LowStockReport($products));
        }

        $this->info("Report {$admins->count()} admin(s) ko queue mein daal di gayi ({$products->count()} products).");

        return self::SUCCESS;
    }
}