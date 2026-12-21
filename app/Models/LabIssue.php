<?php

namespace App\Models;

use App\Enums\ExternalTarget;
use App\Enums\IssueCategory;
use App\Enums\IssueStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LabIssue extends Model
{
    use HasUuids, SoftDeletes;

    protected $table = 'lab_issues';

    protected $fillable = [
        'ticket_code',
        'reporter_id',
        'period_id',
        'category',
        'lab_id',
        'location_note',
        'subject',
        'description',
        'attachment_path',
        'status',
        'assigned_to',
        'external_target',
        'external_note',
        'is_anonymous',
        'rejection_reason',
        'converted_repair_id',
        'resolved_at',
        'closed_at',
    ];

    protected $casts = [
        'category' => IssueCategory::class,
        'status' => IssueStatus::class,
        'external_target' => ExternalTarget::class,
        'is_anonymous' => 'boolean',
        'resolved_at' => 'datetime',
        'closed_at' => 'datetime',
    ];

    public function reporter()
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function lab()
    {
        return $this->belongsTo(Labs::class, 'lab_id');
    }

    public function period()
    {
        return $this->belongsTo(Period::class, 'period_id');
    }

    public function convertedRepair()
    {
        return $this->belongsTo(Repair::class, 'converted_repair_id');
    }

    public function responses()
    {
        return $this->hasMany(LabIssueResponse::class, 'lab_issue_id')->orderBy('created_at');
    }

    public function publicResponses()
    {
        return $this->hasMany(LabIssueResponse::class, 'lab_issue_id')
            ->where('is_internal', false)
            ->orderBy('created_at');
    }
}
