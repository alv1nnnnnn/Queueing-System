<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = ['name', 'code', 'is_active'];

    public function tickets()
    {
        return $this->hasMany(QueueTicket::class);
    }
}
