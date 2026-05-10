<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProjectProposal extends Model
{
    use HasFactory, HasUuid, SoftDeletes;

    protected $fillable = [
        'project_id',
        'proposal_number',
        'title',
        'client_name',
        'issue_date',
        'validity_days',
        'total_value',
        'simple_adjustment',
        'additional_information',
        'version',
    ];

    protected $guarded = [
        'id',
        'uuid',
    ];

    protected $casts = [
        'uuid' => 'string',
        'issue_date' => 'date',
        'validity_days' => 'integer',
        'total_value' => 'decimal:2',
        'simple_adjustment' => 'decimal:2',
        'version' => 'integer',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class)->withTrashed();
    }

    public function items(): HasMany
    {
        return $this->hasMany(ProjectProposalItem::class)->orderBy('sort_order');
    }
}
