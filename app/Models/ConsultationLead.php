<?php

namespace App\Models;

use App\Enums\LeadStatus;
use App\Enums\UserRole;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConsultationLead extends Model
{
    use HasFactory;

    protected $table = 'consultation_leads';

    protected $primaryKey = 'lead_id';

    protected $fillable = [
        'client_user_id',
        'agency_id',
        'client_type',
        'status',
        'profile_snapshot',
        'viewed_at',
        'contacted_at',
    ];

    protected function casts(): array
    {
        return [
            'client_type' => UserRole::class,
            'status' => LeadStatus::class,
            'profile_snapshot' => 'array',
            'viewed_at' => 'datetime',
            'contacted_at' => 'datetime',
        ];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'client_user_id', 'user_id');
    }

    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agency::class, 'agency_id', 'agency_id');
    }

    public function scopeForAgency(Builder $query, int $agencyId): Builder
    {
        return $query->where('agency_id', $agencyId);
    }

    public function scopeForClient(Builder $query, int $userId): Builder
    {
        return $query->where('client_user_id', $userId);
    }

    public function scopeByStatus(Builder $query, LeadStatus $status): Builder
    {
        return $query->where('status', $status);
    }
}
