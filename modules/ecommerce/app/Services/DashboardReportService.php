<?php

namespace Modules\Ecommerce\Services;

use Carbon\Carbon;
use Illuminate\Support\Carbon as SupportCarbon;
use Illuminate\Support\Facades\DB;
use Modules\Ecommerce\Enums\OrderStatus;
use Modules\Ecommerce\Enums\PaymentStatus;

class DashboardReportService
{
    /**
     * @return array<string, mixed>
     */
    public function summary(?Carbon $from = null, ?Carbon $to = null): array
    {
        $from ??= SupportCarbon::now()->startOfMonth();
        $to ??= SupportCarbon::now()->endOfDay();

        $paidQuery = fn () => DB::table('ecommerce_orders')
            ->where('payment_status', PaymentStatus::Paid->value)
            ->whereBetween('paid_at', [$from, $to]);

        $revenuePaid = (int) $paidQuery()->sum('total');
        $paidCount = (int) $paidQuery()->count();

        $ordersInRange = fn () => DB::table('ecommerce_orders')
            ->whereBetween('created_at', [$from, $to]);

        $ordersCount = [];
        foreach (OrderStatus::cases() as $case) {
            $ordersCount[$case->value] = 0;
        }
        foreach ($ordersInRange()->select('status', DB::raw('COUNT(*) as aggregate'))->groupBy('status')->get() as $row) {
            $ordersCount[(string) $row->status] = (int) $row->aggregate;
        }

        $paymentCounts = [];
        foreach (PaymentStatus::cases() as $case) {
            $paymentCounts[$case->value] = 0;
        }
        foreach ($ordersInRange()->select('payment_status', DB::raw('COUNT(*) as aggregate'))->groupBy('payment_status')->get() as $row) {
            $paymentCounts[(string) $row->payment_status] = (int) $row->aggregate;
        }

        $topProducts = DB::table('ecommerce_order_items as oi')
            ->join('ecommerce_orders as o', 'o.id', '=', 'oi.order_id')
            ->whereBetween('o.created_at', [$from, $to])
            ->groupBy('oi.product_name', 'oi.sku')
            ->select(
                'oi.product_name',
                'oi.sku',
                DB::raw('SUM(oi.quantity) as quantity'),
                DB::raw('SUM(oi.total) as total')
            )
            ->orderByDesc(DB::raw('SUM(oi.quantity)'))
            ->limit(10)
            ->get()
            ->map(fn ($row) => [
                'product_name' => (string) $row->product_name,
                'sku' => $row->sku,
                'quantity' => (int) $row->quantity,
                'total' => (int) $row->total,
            ])
            ->all();

        $dateExpression = DB::getDriverName() === 'sqlite'
            ? "strftime('%Y-%m-%d', paid_at)"
            : 'DATE(paid_at)';

        $dailyRevenue = $paidQuery()
            ->select(DB::raw($dateExpression.' as day'), DB::raw('SUM(total) as total'))
            ->groupBy(DB::raw($dateExpression))
            ->orderBy('day')
            ->get()
            ->map(fn ($row) => [
                'date' => (string) $row->day,
                'total' => (int) $row->total,
            ])
            ->all();

        return [
            'from' => $from->toDateTimeString(),
            'to' => $to->toDateTimeString(),
            'revenue_paid' => $revenuePaid,
            'paid_orders_count' => $paidCount,
            'average_order_value' => $paidCount > 0 ? (int) round($revenuePaid / $paidCount) : 0,
            'orders_count' => $ordersCount,
            'payment_counts' => $paymentCounts,
            'top_products' => $topProducts,
            'daily_revenue' => $dailyRevenue,
        ];
    }
}
