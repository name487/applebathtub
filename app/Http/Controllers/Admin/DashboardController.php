<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\RefundStatus;
use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Models\Order;
use App\Models\Refund;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $paid = Order::whereIn('payment_status', [PaymentStatus::Paid, PaymentStatus::PartiallyRefunded, PaymentStatus::Refunded]);

        return view('admin.dashboard', [
            'stats' => [
                'revenue' => (int) (clone $paid)->selectRaw('COALESCE(SUM(total - refunded_amount), 0) as net')->value('net'),
                'revenueThisMonth' => (int) (clone $paid)->where('paid_at', '>=', now()->startOfMonth())
                    ->selectRaw('COALESCE(SUM(total - refunded_amount), 0) as net')->value('net'),
                'paidOrders' => (clone $paid)->count(),
                'toShip' => Order::whereIn('status', [OrderStatus::Confirmed, OrderStatus::Processing])->count(),
                'inTransit' => Order::where('status', OrderStatus::Shipped)->count(),
                'refundRequests' => Refund::where('status', RefundStatus::Requested)->count(),
                'newEnquiries' => Enquiry::where('status', 'new')->count(),
                'customers' => User::where('is_admin', false)->count(),
            ],
            'recentOrders' => Order::latest()->limit(8)->get(),
        ]);
    }
}
