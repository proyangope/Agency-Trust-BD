<?php

namespace App\Models;

use App\Enums\ReviewStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    use HasFactory;

    /**
     * Centralized destination countries for verified reviews and filters.
     *
     * @var list<string>
     */
    public const COUNTRIES = [
        'UK',
        'Canada',
        'Australia',
        'USA',
        'Italy',
        'Germany',
        'Malaysia',
        'Romania',
        'Saudi Arabia',
        'UAE',
        'Japan',
        'South Korea',
        'Other',
    ];

    protected $table = 'reviews';

    protected $primaryKey = 'review_id';

    protected $fillable = [
        'client_user_id',
        'agency_id',
        'country',
        'rating',
        'review_text',
        'proof_doc',
        'status',
        'admin_note',
        'agency_reply',
        'replied_at',
        'moderated_at',
        'moderated_by',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'status' => ReviewStatus::class,
            'replied_at' => 'datetime',
            'moderated_at' => 'datetime',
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

    public function moderatedByAdmin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'moderated_by', 'user_id');
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status', ReviewStatus::APPROVED);
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', ReviewStatus::PENDING);
    }

    public function scopeVisiblePublicly(Builder $query): Builder
    {
        return $query->whereIn('status', [ReviewStatus::APPROVED, ReviewStatus::PENDING]);
    }

    public function isEvidenceVerified(): bool
    {
        return $this->status === ReviewStatus::APPROVED;
    }

    public function scopeForCountry(Builder $query, string $country): Builder
    {
        return $query->where(function (Builder $sub) use ($country): void {
            $sub->where('country', $country)
                ->orWhere(function (Builder $fallback) use ($country): void {
                    $fallback->where(function (Builder $missing): void {
                        $missing->whereNull('country')->orWhere('country', '');
                    })->whereHas('agency', function (Builder $agencyQuery) use ($country): void {
                        $agencyQuery->whereJsonContains('target_countries', $country);
                    });
                });
        });
    }

    public function canReceiveAgencyReply(): bool
    {
        return $this->status === ReviewStatus::APPROVED && $this->agency_reply === null;
    }
}
