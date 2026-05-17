<?php

namespace App\Models;

use App\Models\Concerns\EnterpriseModel;

class PerformancePeriod extends EnterpriseModel
{
    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }
}
