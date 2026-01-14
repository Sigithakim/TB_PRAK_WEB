<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rundown extends Model
{
    protected $fillable = [
        'event_id',
        'time',
        'activity',
        'speaker',
        'order',
    ];

    protected $casts = [
        'time' => 'datetime:H:i',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}
