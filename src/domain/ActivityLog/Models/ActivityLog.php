<?php

namespace Domain\ActivityLog\Models;

use App\Models\User;
use Domain\ActivityLog\Factories\ActivityLogFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Support\Database\Model;

class ActivityLog extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'action_type',
        'description',
        'url',
        'model_class',
        'model_id',
        'user_agent',
        'ip_address',
        'metadata',
        'user_id',
        'modified_by',
        'added_by',
    ];

    protected static function newFactory(): ActivityLogFactory
    {
        return new ActivityLogFactory();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id')->withTrashed();
    }

    public function modifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'modified_by')->withTrashed();
    }

    public function addedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'added_by')->withTrashed();
    }

    public function fileColumnNames(): array
    {
        return [];
    }
}
