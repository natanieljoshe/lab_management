<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Repair extends Model
{
    use HasUuids;

    protected $fillable = [
        'ticket_code',
        'name',
        'reported_by',
        'period_id',
    ];

    public const PIVOT_COLUMNS = [
        'id',
        'location_snapshot',
        'attachment_path',
        'assigned_to',
        'external_target',
        'external_note',
        'issue_description',
        'status',
        'repair_notes',
        'internal_notes',
        'resolution_reason',
        'started_at',
        'completed_at',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];
    
    public function reporter()
    {
        return $this->belongsTo(User::class, 'reported_by');
    }

    public function repairs_item()
    {
        return $this->hasMany(Repairs_item::class, 'repair_id');
    }

    public function items()
    {
        return $this->morphedByMany(Items::class, 'itemable', 'repairs_items')
            ->using(Repairs_item::class)
            ->withPivot(self::PIVOT_COLUMNS);
    }

    public function components()
    {
        return $this->morphedByMany(Components::class, 'itemable', 'repairs_items')
            ->using(Repairs_item::class)
            ->withPivot(self::PIVOT_COLUMNS);
    }
    public function period()
    {
        return $this->belongsTo(Period::class);
    }

    public static function resolveLocationSnapshot(Items|Components $model): string
    {
        if ($model instanceof Items) {
            $model->loadMissing(['desk.lab', 'lab']);
            if ($model->desk) {
                return trim(($model->desk->lab?->name ?? 'Lab') . ' - Meja ' . $model->desk->location);
            }
            if ($model->lab) {
                return $model->lab->name . ' - Storage';
            }

            return 'Gudang / Belum Terpasang';
        }

        $model->loadMissing(['item.desk.lab', 'item.lab', 'lab']);
        if ($model->item?->desk) {
            return trim(($model->item->desk->lab?->name ?? 'Lab') . ' - Meja ' . $model->item->desk->location);
        }
        if ($model->item?->lab) {
            return $model->item->lab->name . ' - Storage';
        }
        if ($model->lab) {
            return $model->lab->name . ' - Storage';
        }

        return 'Gudang / Belum Terpasang';
    }
}
