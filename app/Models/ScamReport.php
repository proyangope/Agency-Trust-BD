<?php

namespace App\Models;

use App\Enums\ScamReportStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ScamReport extends Model
{
    use HasFactory;

    protected $table = 'scam_reports';

    protected $primaryKey = 'report_id';

    protected $fillable = [
        'reporter_user_id',
        'agency_id',
        'reason',
        'evidence_doc',
        'status',
        'admin_action',
        'admin_note',
        'resolved_at',
        'resolved_by',
    ];

    protected function casts(): array
    {
        return [
            'status' => ScamReportStatus::class,
            'resolved_at' => 'datetime',
        ];
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporter_user_id', 'user_id');
    }

    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agency::class, 'agency_id', 'agency_id');
    }

    public function resolvedByAdmin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by', 'user_id');
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', ScamReportStatus::PENDING);
    }
}
