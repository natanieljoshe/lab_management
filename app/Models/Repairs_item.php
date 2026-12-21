<?php

namespace App\Models;

use App\Enums\ExternalTarget;
use App\Enums\RepairStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\MorphPivot;

class Repairs_item extends MorphPivot
{
    use HasUuids;

    public $timestamps = true;
    protected $table = 'repairs_items';

    protected $fillable = [
        'itemable_type',
        'itemable_id',
        'location_snapshot',
        'started_at',
        'completed_at',
        'issue_description',
        'attachment_path',
        'status',
        'assigned_to',
        'external_target',
        'external_note',
        'repair_notes',
        'internal_notes',
        'resolution_reason',
        'repair_id',
    ];

    protected $casts = [
        'status' => RepairStatus::class,
        'external_target' => ExternalTarget::class,
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function repair()
    {
        return $this->belongsTo(Repair::class);
    }

    public function itemable()
    {
        return $this->morphTo();
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function statusEnum(): RepairStatus
    {
        return $this->status instanceof RepairStatus
            ? $this->status
            : RepairStatus::from((string) $this->status);
    }

    public function externalTargetLabel(): ?string
    {
        if ($this->external_target instanceof ExternalTarget) {
            return $this->external_target->label();
        }

        return $this->external_target
            ? (ExternalTarget::tryFrom((string) $this->external_target)?->label() ?? (string) $this->external_target)
            : null;
    }

    public static function hasOtherActiveRepair(string $itemableType, string $itemableId, string $excludeId): bool
    {
        return self::where('itemable_type', $itemableType)
            ->where('itemable_id', $itemableId)
            ->where('id', '!=', $excludeId)
            ->whereIn('status', RepairStatus::activeValues())
            ->exists();
    }
}
