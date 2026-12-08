<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['action_id', 'name', 'status', 'start_date', 'end_date', 'planned_value', 'realized_value', 'completed'])]
class Initiative extends Model
{
    use Auditable, SoftDeletes;

    protected function casts(): array
    {
        return [
            'completed' => 'boolean',
            'start_date' => 'date',
            'end_date' => 'date',
            'planned_value' => 'decimal:2',
            'realized_value' => 'decimal:2',
        ];
    }

    public function action(): BelongsTo
    {
        return $this->belongsTo(Action::class);
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'initiative_users')->withTimestamps();
    }

    public function attachments(): MorphMany
    {
        return $this->morphMany(Attachment::class, 'attachable');
    }

    public function followUps(): MorphMany
    {
        return $this->morphMany(FollowUp::class, 'followupable');
    }
}
