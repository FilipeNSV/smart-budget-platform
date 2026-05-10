<?php

namespace App\Models;

use App\Enums\AuditModelType;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property string $uuid
 * @property int|null $user_actor_id
 * @property AuditModelType|null $model_type
 * @property string|null $model_uuid
 * @property string $event
 * @property string $title
 * @property string|null $description
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User|null $actor
 *
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLog newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLog newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLog query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLog whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLog whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLog whereEvent($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLog whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLog whereModelType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLog whereModelUuid($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLog whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLog whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLog whereUserActorId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLog whereUuid($value)
 *
 * @mixin \Eloquent
 */
class AuditLog extends Model
{
    use HasUuid;

    protected $table = 'audit_logs';

    protected $fillable = [
        'uuid',
        'user_actor_id',
        'model_type',
        'model_uuid',
        'event',
        'title',
        'description',
    ];

    /**
     * Automatically cast attributes.
     */
    protected $casts = [
        'model_type' => AuditModelType::class,
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * User who executed the action.
     */
    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_actor_id');
    }

    /**
     * Resolve the related model dynamically (manual morph using uuid).
     */
    public function model()
    {
        if (! $this->model_type || ! $this->model_uuid) {
            return null;
        }

        return $this->model_type->getModelClass()::where('uuid', $this->model_uuid)->first();
    }
}
