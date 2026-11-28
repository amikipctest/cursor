<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['rate_date', 'base', 'quote', 'rate'])]
class FxRate extends Model
{
    protected function casts(): array
    {
        return [
            'rate_date' => 'date',
            'rate' => 'float',
        ];
    }
}
