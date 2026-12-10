<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Service extends Model
{
    protected $fillable = ['category_id', 'sub_category', 'description', 'uom', 'extra_uoms', 'rate', 'rate_note', 'is_active'];

    protected $casts = ['rate' => 'decimal:2', 'is_active' => 'boolean', 'extra_uoms' => 'array'];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function getLabelAttribute(): string
    {
        return trim(($this->sub_category ? $this->sub_category . ' — ' : '') . $this->description);
    }
}