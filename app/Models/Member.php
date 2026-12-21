<?php

namespace App\Models;

use App\Enums\MemberKind;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class Member extends Authenticatable
{
    use HasApiTokens, HasFactory, HasUuids, LogsActivity, Notifiable, SoftDeletes;

    public const STATUS_PENDING = 'pending';

    public const STATUS_ACTIVE = 'aktif';

    public const STATUS_REJECTED = 'ditolak';

    public const STATUS_INACTIVE = 'nonaktif';

    protected $fillable = [
        'member_type_id',
        'member_no',
        'name',
        'kind',
        'nis_nip',
        'class_name',
        'gender',
        'phone',
        'email',
        'password',
        'address',
        'origin',
        'rfid_uid',
        'barcode',
        'qr_token',
        'membership_expires_at',
        'is_active',
        'is_group',
        'contact_person',
        'photo_path',
        'notes',
        'google_id',
        'google_email',
        'avatar_url',
        'email_verified_at',
        'status',
        'approved_by',
        'approved_at',
        'rejection_note',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'kind' => MemberKind::class,
            'membership_expires_at' => 'date',
            'is_active' => 'boolean',
            'is_group' => 'boolean',
            'password' => 'hashed',
            'email_verified_at' => 'datetime',
            'approved_at' => 'datetime',
            'last_login_at' => 'datetime',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'email', 'phone', 'address', 'origin', 'status', 'approved_at', 'rejection_note', 'is_active'])
            ->logOnlyDirty()
            ->useLogName('member');
    }

    public function memberType(): BelongsTo
    {
        return $this->belongsTo(MemberType::class);
    }

    public function visits(): HasMany
    {
        return $this->hasMany(Visit::class);
    }

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    public function sanctions(): HasMany
    {
        return $this->hasMany(MemberSanction::class);
    }

    public function readingHistories(): HasMany
    {
        return $this->hasMany(ReadingHistory::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function isMemberActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }
}
