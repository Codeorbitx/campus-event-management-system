<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'description', 'category', 'event_date', 'venue', 'capacity', 'banner_image'];

    public function students()
    {
        return $this->belongsToMany(User::class, 'event_student')->withPivot('status')->withTimestamps();
    }

    public function getStatusAttribute()
    {
        $today = now()->format('Y-m-d');
        $eventDate = $this->event_date;

        if ($eventDate < $today) {
            return 'closed';
        } elseif ($eventDate == $today) {
            return 'ongoing';
        } else {
            return 'upcoming';
        }
    }

    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'upcoming' => 'success',
            'ongoing' => 'warning',
            'closed' => 'danger',
        };
    }
}