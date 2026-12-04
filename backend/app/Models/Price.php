<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['pass_id', 'class', 'age_group', 'price'])]
#[Table(timestamps: false)]
class Price extends Model
{
    public function pass(): BelongsTo
    {
        return $this->belongsTo(Pass::class);
    }
}
