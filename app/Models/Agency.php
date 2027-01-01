<?php

namespace App\Models;

use App\Enums\AgencyStatus;
use App\Enums\ReviewStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Agency extends Model
{
    use HasFactory;

    protected $table = 'agencies';

    protected $primaryKey = 'agency_id';

    protected $fillable = [
        'user_id',
        'agency_name',
        'logo_path',
        'city',
        'office_address',
        'google_maps_url',
        'whatsapp_no',
        'phone_no',
        'description',
        'services',
        'target_countries',
        'trade_license_doc',
        'owner_nid_doc',
        'office_photo_doc',
        'bmet_rl_no',
        'bmet_rl_doc',
        'mocat_atab_no',
        'mocat_atab_doc',
        'status',
        'rejection_reason',
        'base_docs_verified',
        'regulatory_verified',
        'penalty_deduction',
        'trust_score',
        'verified_at',
        'verified_by',
    ];

    protected function casts(): array
    {
        return [
            'services' => 'array',
            'target_countries' => 'array',
            'status' => AgencyStatus::class,
            'base_docs_verified' => 'boolean',
            'regulatory_verified' => 'boolean',
            'penalty_deduction' => 'integer',
            'trust_score' => 'integer',
            'verified_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function verifiedByAdmin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by', 'user_id');
    }

    public function leads(): HasMany
    {
        return $this->hasMany(ConsultationLead::class, 'agency_id', 'agency_id');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'agency_id', 'agency_id');
    }

    public function approvedReviews(): HasMany
    {
        return $this->hasMany(Review::class, 'agency_id', 'agency_id')
            ->where('status', ReviewStatus::APPROVED);
    }

    public function publicReviews(): HasMany
    {
        return $this->hasMany(Review::class, 'agency_id', 'agency_id')
            ->whereIn('status', [ReviewStatus::APPROVED, ReviewStatus::PENDING]);
    }

    public function scamReports(): HasMany
    {
        return $this->hasMany(ScamReport::class, 'agency_id', 'agency_id');
    }

    public function bookmarkedByUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'saved_agencies', 'agency_id', 'user_id')
            ->withTimestamps();
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status', AgencyStatus::APPROVED);
    }

    public function scopeBmetVerified(Builder $query): Builder
    {
        return $query->where('regulatory_verified', true)
            ->whereNotNull('bmet_rl_no')
            ->where('bmet_rl_no', '!=', '');
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['search'] ?? null, function (Builder $q, string $search) {
                $escaped = addcslashes($search, '%_\\');
                $q->where(function (Builder $sub) use ($escaped) {
                    $sub->where('agency_name', 'like', "%{$escaped}%")
                        ->orWhere('city', 'like', "%{$escaped}%")
                        ->orWhere('bmet_rl_no', 'like', "%{$escaped}%");
                });
            })
            ->when($filters['country'] ?? null, function (Builder $q, string $country) {
                $q->whereJsonContains('target_countries', $country);
            })
            ->when($filters['service'] ?? null, function (Builder $q, string $service) {
                $q->whereJsonContains('services', $service);
            })
            ->when($filters['city'] ?? null, function (Builder $q, string $city) {
                $q->where('city', $city);
            })
            ->when(! empty($filters['bmet_only']), function (Builder $q) {
                $q->bmetVerified();
            })
            ->when(! empty($filters['verified_only']), function (Builder $q) {
                $q->where('base_docs_verified', true);
            });
    }

    protected function whatsappUrl(): Attribute
    {
        return Attribute::get(function (): ?string {
            $raw = $this->whatsapp_no;
            if (! filled($raw)) {
                return null;
            }

            $digits = preg_replace('/\D+/', '', $raw);
            if ($digits === '') {
                return null;
            }

            if (str_starts_with($digits, '0')) {
                $digits = '88' . $digits;
            }

            return 'https://wa.me/' . $digits;
        });
    }

    protected function contactPhone(): Attribute
    {
        return Attribute::get(function (): ?string {
            return $this->phone_no ?: $this->whatsapp_no ?: $this->user?->phone;
        });
    }

    protected function logoUrl(): Attribute
    {
        return Attribute::get(function (): ?string {
            return $this->logo_path ? asset('storage/' . ltrim($this->logo_path, '/')) : null;
        });
    }

    public function isApproved(): bool
    {
        return $this->status === AgencyStatus::APPROVED;
    }

    public function isBmetVerified(): bool
    {
        return $this->regulatory_verified && filled($this->bmet_rl_no);
    }

    public function isMocatVerified(): bool
    {
        return $this->regulatory_verified && filled($this->mocat_atab_no);
    }

    public function hasAllBaseDocsUploaded(): bool
    {
        return filled($this->trade_license_doc)
            && filled($this->owner_nid_doc)
            && filled($this->office_photo_doc);
    }
}
