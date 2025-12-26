<?php

namespace App\Jobs;

use App\Mail\DailySalesReport;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class SendDailySalesReport implements ShouldQueue
{
    use Queueable;

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // Get today's sales
        $today = now()->startOfDay();
        $tomorrow = now()->copy()->addDay()->startOfDay();

        $sales = OrderItem::whereBetween('created_at', [$today, $tomorrow])
            ->select('product_id', DB::raw('SUM(quantity) as total_quantity'), DB::raw('SUM(quantity * price) as total_revenue'))
            ->with('product:id,name')
            ->groupBy('product_id')
            ->get();

        // Get admin user
        $admin = User::where('email', 'admin@example.com')->first();

        if ($admin && $sales->isNotEmpty()) {
            Mail::to($admin->email)->send(new DailySalesReport($sales));
        }
    }
}
