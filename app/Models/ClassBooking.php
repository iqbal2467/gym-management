<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClassBooking extends Model
{
    protected $fillable = [
        'member_id',
        'class_schedule_id',
        'class_date',
        'status',
        'booked_at',
        'attended_at',
    ];

    protected function casts(): array
    {
        return [
            'class_date'  => 'date',
            'booked_at'   => 'datetime',
            'attended_at' => 'datetime',
        ];
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(ClassSchedule::class, 'class_schedule_id');
    }
}
