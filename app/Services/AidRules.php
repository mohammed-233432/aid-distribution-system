<?php

namespace App\Services;

use App\Models\Distribution;
use App\Models\Family;
use Carbon\Carbon;

class AidRules
{
    public static function monthlyLimitMessage(Family $family, ?Carbon $date = null): ?string
    {
        $max = config('aid.max_distributions_per_family_per_month', 0);

        if ($max <= 0) {
            return null;
        }

        $date ??= now();

        $count = Distribution::query()
            ->completed()
            ->where('family_id', $family->id)
            ->whereYear('distribution_date', $date->year)
            ->whereMonth('distribution_date', $date->month)
            ->count();

        if ($count >= $max) {
            return "تجاوزت العائلة الحد الأقصى ({$max} توزيعات في هذا الشهر).";
        }

        return null;
    }
}
