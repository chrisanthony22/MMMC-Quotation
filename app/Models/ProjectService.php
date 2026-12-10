<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectService extends Model
{
    protected $fillable = [
        'project_id', 'service_id', 'category_name', 'description', 'uom', 'qty', 'multipliers', 'rate',
        'planned_start', 'planned_end', 'actual_start', 'actual_end', 'percent_complete', 'remarks', 'sort_order',
    ];

    protected $casts = [
        'qty' => 'float', 'rate' => 'float', 'multipliers' => 'array',
        'planned_start' => 'date', 'planned_end' => 'date',
        'actual_start' => 'date', 'actual_end' => 'date',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function getTotalAttribute(): float
    {
        $total = $this->qty * $this->rate;

        foreach ($this->multipliers ?? [] as $m) {
            $total *= (float) $m['qty'];
        }

        return round($total, 2);
    }
}