<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'admin_id',
        'title',
        'description',
        'location',
        'start_date',
        'end_date',
        'max_participants',
        'status',
        'banner_image',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];

    /**
     * Admin who created this event
     */
    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    /**
     * Event media (posters, banners)
     */
    public function media()
    {
        return $this->hasMany(EventMedia::class);
    }

    /**
     * Event speakers
     */
    public function speakers()
    {
        return $this->hasMany(Speaker::class);
    }

    /**
     * Event facilities
     */
    public function facilities()
    {
        return $this->hasMany(Facility::class);
    }

    /**
     * Event rundown/schedule
     */
    public function rundowns()
    {
        return $this->hasMany(Rundown::class)->orderBy('order');
    }

    /**
     * Event registrations
     */
    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    /**
     * Scope for published events
     */
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }
}

