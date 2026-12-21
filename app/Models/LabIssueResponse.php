<?php

namespace App\Models;

use App\Enums\IssueStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class LabIssueResponse extends Model
{
    use HasUuids;

    protected $table = 'lab_issue_responses';

    protected $fillable = [
        'lab_issue_id',
        'sender_id',
        'message',
        'status_change',
        'is_internal',
    ];

    protected $casts = [
        'status_change' => IssueStatus::class,
        'is_internal' => 'boolean',
    ];

    public function labIssue()
    {
        return $this->belongsTo(LabIssue::class, 'lab_issue_id');
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }
}
