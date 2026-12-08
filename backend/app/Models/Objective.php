<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['axis_id', 'name', 'status', 'start_date', 'end_date', 'planned_value', 'realized_value'])]
class Objective extends Model
{
    use Auditable, SoftDeletes;

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'planned_value' => 'decimal:2',
            'realized_value' => 'decimal:2',
        ];
    }

    public function axis(): BelongsTo
    {
        return $this->belongsTo(Axis::class);
    }

    public function actions(): HasMany
    {
        return $this->hasMany(Action::class);
    }
}
