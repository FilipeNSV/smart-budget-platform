<?php

namespace App\Models;

use App\Enums\AuditModelType;
use App\Enums\BudgetStatus;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Budget extends Model
{
    use HasFactory, HasUuid, SoftDeletes;

    protected $fillable = [
        'project_id',
        'budget_type_id',
        'area',
        'area_to_buy',
        'losses',
        'optimization',
        'direct_cost',
        'indirect_cost',
        'unit_price',
        'final_price',
        'status',
        'company_id',
    ];

    protected $guarded = [
        'id',
        'uuid',
    ];

    protected $casts = [
        'uuid' => 'string',
        'area' => 'decimal:2',
        'area_to_buy' => 'decimal:2',
        'losses' => 'decimal:2',
        'optimization' => 'decimal:2',
        'direct_cost' => 'decimal:2',
        'indirect_cost' => 'decimal:2',
        'unit_price' => 'decimal:2',
        'final_price' => 'decimal:2',
        'status' => BudgetStatus::class,
    ];

    public function type(): BelongsTo
    {
        return $this->belongsTo(BudgetType::class, 'budget_type_id')->withTrashed();
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(BudgetItem::class)->orderBy('sort_order');
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class, 'model_uuid', 'uuid')
            ->where('model_type', AuditModelType::BUDGET);
    }
}
