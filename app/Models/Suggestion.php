<?php

namespace App\Models;

use App\Enums\SuggestionCategory;
use App\Enums\SuggestionStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Suggestion extends Model
{
    use HasUuids, SoftDeletes;

    protected $table = 'suggestions';

    protected $fillable = [
        'ticket_code',
        'reporter_id',
        'period_id',
        'category',
        'lab_id',
        'title',
        'description',
        'attachment_path',
        'status',
        'reviewed_by',
        'admin_response',
        'reviewed_at',
    ];

    protected $casts = [
        'category' => SuggestionCategory::class,
        'status' => SuggestionStatus::class,
        'reviewed_at' => 'datetime',
    ];

    public function reporter()
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function lab()
    {
        return $this->belongsTo(Labs::class, 'lab_id');
    }

    public function period()
    {
        return $this->belongsTo(Period::class, 'period_id');
    }
}
