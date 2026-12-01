<?php

namespace App\Console\Commands;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('shop:expire-unpaid-orders')]
#[Description('Cancel orders that were never paid for')]
class ExpireUnpaidOrders extends Command
{
    public function handle(): int
    {
        $cancelled = Order::where('status', OrderStatus::Pending)
            ->whereIn('payment_status', [PaymentStatus::Unpaid, PaymentStatus::Failed])
            ->where('created_at', '<', now()->subHours(config('shop.unpaid_order_expiry_hours')))
            ->update(['status' => OrderStatus::Cancelled, 'cancelled_at' => now()]);

        $this->info("Cancelled {$cancelled} unpaid order(s).");

        return self::SUCCESS;
    }
}
