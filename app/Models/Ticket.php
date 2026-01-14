<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = [
        'registration_id',
        'ticket_number',
        'qr_code_path',
        'status',
        'used_at',
        'validated_at',
    ];

    protected $casts = [
        'used_at' => 'datetime',
        'validated_at' => 'datetime',
    ];

    public function registration()
    {
        return $this->belongsTo(Registration::class);
    }
}
