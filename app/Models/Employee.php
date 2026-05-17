<?php

namespace App\Models;

use App\Models\Concerns\EnterpriseModel;

class Employee extends EnterpriseModel
{
    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'joined_date' => 'date',
            'resigned_date' => 'date',
        ];
    }
}
