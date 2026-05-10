<?php

namespace App\Models;

use App\Enums\ResourceUserPermissions;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $uuid
 * @property int $user_id
 * @property string $resource
 * @property bool $can_create
 * @property bool $can_index
 * @property bool $can_show
 * @property bool $can_edit
 * @property bool $can_delete
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $user
 *
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserPermission newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserPermission newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserPermission query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserPermission whereCanCreate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserPermission whereCanDelete($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserPermission whereCanEdit($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserPermission whereCanIndex($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserPermission whereCanShow($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserPermission whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserPermission whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserPermission whereResource($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserPermission whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserPermission whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserPermission whereUuid($value)
 *
 * @mixin \Eloquent
 */
class UserPermission extends Model
{
    use HasUuid;

    protected $fillable = [
        'user_id',
        'resource',
        'can_create',
        'can_index',
        'can_show',
        'can_edit',
        'can_delete',
    ];

    protected $guarded = [
        'id',
        'uuid',
    ];

    protected $casts = [
        'resource' => ResourceUserPermissions::class,
        'can_create' => 'boolean',
        'can_index' => 'boolean',
        'can_show' => 'boolean',
        'can_edit' => 'boolean',
        'can_delete' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
