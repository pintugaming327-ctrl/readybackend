<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class WorkOrderNumberGenerator
{
    public static function generate(): string
    {
        // Determine financial year (Apr-Mar)
        $year = now()->month >= 4
            ? now()->year . '-' . (now()->year + 1)
            : (now()->year - 1) . '-' . now()->year;

        // Get last number from work_orders
        $lastOrderNo = DB::table('work_orders')
            ->where('work_order_no', 'like', "%{$year}%")
            ->lockForUpdate()
            ->orderByDesc('id')
            ->value('work_order_no');

        // Get last number from work_order_revises
        $lastReviseNo = DB::table('work_order_revises')
            ->where('work_order_revise_no', 'like', "%{$year}%")
            ->lockForUpdate()
            ->orderByDesc('id')
            ->value('work_order_revise_no');

        // Extract counters
        $lastOrderCounter = self::extractCounter($lastOrderNo);
        $lastReviseCounter = self::extractCounter($lastReviseNo);

        // Get max of both
        $lastCounter = max($lastOrderCounter, $lastReviseCounter);

        $nextCounter = str_pad($lastCounter + 1, 3, '0', STR_PAD_LEFT);

        return "NIC/Trg/{$year}/{$nextCounter}";
    }

    private static function extractCounter(?string $number): int
    {
        if (!$number) {
            return 0;
        }
        preg_match('/(\d{3})$/', $number, $matches);
        return isset($matches[1]) ? (int) $matches[1] : 0;
    }
}
