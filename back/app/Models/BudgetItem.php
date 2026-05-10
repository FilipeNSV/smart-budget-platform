<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class BudgetItem extends Model
{
    use HasFactory, HasUuid, SoftDeletes;

    protected $fillable = [
        'budget_id',
        'group_key',
        'code',
        'description',
        'unit',
        'unit_cost',
        'rate',
        'quantity',
        'total',
        'is_manual',
        'sort_order',
    ];

    protected $guarded = [
        'id',
        'uuid',
    ];

    protected $casts = [
        'uuid' => 'string',
        'unit_cost' => 'decimal:2',
        'rate' => 'decimal:2',
        'quantity' => 'decimal:2',
        'total' => 'decimal:2',
        'is_manual' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function budget(): BelongsTo
    {
        return $this->belongsTo(Budget::class);
    }
}
