<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QueueTicket extends Model
{
    protected $fillable = [
        'service_id',
        'queue_number',
        'sequence_number',
        'status',
        'called_at',
        'completed_at',
    ];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
