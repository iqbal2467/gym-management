<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Member extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'member_code',
        'name',
        'photo',
        'date_of_birth',
        'gender',
        'phone',
        'email',
        'address',
        'joined_at',
        'qr_code',
        'status',
        'branch_id',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'joined_at'     => 'date',
        ];
    }

    /** Relasi ke cabang */
    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    /** Relasi ke user pembuat data */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /** Relasi ke riwayat paket membership */
    public function memberships(): HasMany
    {
        return $this->hasMany(MemberMembership::class);
    }

    /** Relasi ke log check-in */
    public function checkIns(): HasMany
    {
        return $this->hasMany(CheckIn::class);
    }

    /** Relasi ke riwayat booking kelas */
    public function bookings(): HasMany
    {
        return $this->hasMany(ClassBooking::class);
    }

    /** Relasi ke catatan member */
    public function notes(): HasMany
    {
        return $this->hasMany(MemberNote::class);
    }
}
