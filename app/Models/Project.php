<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    public const STATUSES = ['planned' => 'Planned', 'ongoing' => 'Ongoing', 'completed' => 'Completed', 'on_hold' => 'On hold'];

    protected $fillable = ['customer_id', 'name', 'vessel_name', 'vessel_loa', 'planned_start', 'planned_end', 'status', 'notes'];

    protected $casts = ['planned_start' => 'date', 'planned_end' => 'date'];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function services(): HasMany
    {
        return $this->hasMany(ProjectService::class)->orderBy('planned_start')->orderBy('sort_order')->orderBy('id');
    }

    public function getTotalAttribute(): float
    {
        return (float) $this->services->sum(fn ($s) => $s->total);
    }
}
