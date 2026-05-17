<?php

namespace App\Models;

use App\Models\Concerns\EnterpriseModel;

class Attendance extends EnterpriseModel
{
    protected function casts(): array
    {
        return [
            'attendance_date' => 'date',
            'clock_in_at' => 'datetime',
            'clock_out_at' => 'datetime',
        ];
    }
}
