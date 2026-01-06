<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QueueTicket extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_name',
        'student_id',
        'date_graduated',
        'purpose',
        'sequence_number',
        'queue_number',
        'window_number',
    ];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
