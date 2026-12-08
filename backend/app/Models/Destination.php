<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'flag_path', 'price_category', 'description', 'image_path'])]
#[Table(timestamps: false)]
class Destination extends Model
{
    public function passes(): HasMany
    {
        return $this->hasMany(Pass::class);
    }
}
