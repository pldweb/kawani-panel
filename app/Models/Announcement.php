<?php

namespace App\Models;

use App\Models\Concerns\EnterpriseModel;

class Announcement extends EnterpriseModel
{
    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }
}
