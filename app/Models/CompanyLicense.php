<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CompanyLicense extends Model
{
    protected $fillable = [
        'company_id',
        'stripe_subscription_id',
        'stripe_price_id',
        'status',
        'starts_at',
        'expires_at',
        'max_technicians',
        'max_devices',
        'last_validated_at',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'expires_at' => 'datetime',
            'last_validated_at' => 'datetime',
            'max_technicians' => 'integer',
            'max_devices' => 'integer',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function devices(): HasMany
    {
        return $this->hasMany(OfflineDevice::class);
    }

    public function isValid(): bool
    {
        return $this->status === 'active'
            && $this->starts_at !== null
            && $this->starts_at->isPast()
            && ($this->expires_at === null || $this->expires_at->isFuture());
    }
}
