<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Models\Order;
use App\Mail\DailySalesReportMail;
use App\Enums\OrderStatus;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class DailySalesReportJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(): void
    {
        $orders = Order::whereDate('created_at', now()->today())
            ->where('status', OrderStatus::Completed)
            ->with('items.product')
            ->get();

        if ($orders->isNotEmpty()) {
            $adminEmail = config('mail.from.address', 'admin@example.com');
            Mail::to($adminEmail)->send(new DailySalesReportMail($orders));
        }
    }
}
