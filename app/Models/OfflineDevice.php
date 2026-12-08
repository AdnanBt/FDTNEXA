<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OfflineDevice extends Model
{
    protected $fillable = [
        'company_license_id',
        'user_id',
        'device_uuid',
        'device_name',
        'platform',
        'is_active',
        'activated_at',
        'last_validated_at',
        'revoked_at',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'activated_at' => 'datetime',
            'last_validated_at' => 'datetime',
            'revoked_at' => 'datetime',
        ];
    }

    public function license(): BelongsTo
    {
        return $this->belongsTo(CompanyLicense::class, 'company_license_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isAuthorized(): bool
    {
        return $this->is_active
            && $this->revoked_at === null
            && $this->license !== null
            && $this->license->isValid();
    }
}
