<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectProposalItem extends Model
{
    use HasFactory, HasUuid;

    protected $fillable = [
        'project_proposal_id',
        'group_key',
        'code',
        'description',
        'unit',
        'quantity',
        'unit_price',
        'total_price',
        'sort_order',
    ];

    protected $guarded = [
        'id',
        'uuid',
    ];

    protected $casts = [
        'uuid' => 'string',
        'project_proposal_id' => 'integer',
        'quantity' => 'decimal:4',
        'unit_price' => 'decimal:4',
        'total_price' => 'decimal:2',
        'sort_order' => 'integer',
    ];

    public function projectProposal(): BelongsTo
    {
        return $this->belongsTo(ProjectProposal::class)->withTrashed();
    }
}
