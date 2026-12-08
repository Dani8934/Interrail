<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['destination_id', 'type', 'travel_days', 'valid_months'])]
#[Table(timestamps: false)]
class Pass extends Model
{
    public function destination(): BelongsTo
    {
        return $this->belongsTo(Destination::class);
    }

    public function prices(): HasMany
    {
        return $this->hasMany(Price::class);
    }
}
