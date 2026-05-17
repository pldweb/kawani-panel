<?php

namespace App\Models;

use App\Models\Concerns\EnterpriseModel;

class JobPosting extends EnterpriseModel
{
    protected function casts(): array
    {
        return [
            'deadline' => 'date',
        ];
    }
}
