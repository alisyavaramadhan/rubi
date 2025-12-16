<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'thread_id',
        'event_date',
        'location',
        'max_attendees',
    ];

    protected $casts = [
        'event_date' => 'datetime',
    ];

    public function thread()
    {
        return $this->belongsTo(Thread::class);
    }

    public function rsvps()
    {
        return $this->hasMany(EventRsvp::class);
    }

    public function attendees()
    {
        return $this->hasMany(EventRsvp::class)->where('status', 'going');
    }

    public function getAttendeeCountAttribute()
    {
        return $this->attendees()->count();
    }

}
