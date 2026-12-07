<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Technician extends Model
{
    protected $fillable = ['name', 'specialization', 'phone', 'is_active'];

    public function repairTickets(): HasMany
    {
        return $this->hasMany(RepairTicket::class);
    }
}
