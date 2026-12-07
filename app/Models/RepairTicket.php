<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RepairTicket extends Model
{
    protected $fillable = [
        'ticket_number',
        'device_id',
        'technician_id',
        'issue_description',
        'diagnosis_notes',
        'status',
        'estimated_cost',
        'received_date',
        'completed_date',
    ];

    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class);
    }

    public function technician(): BelongsTo
    {
        return $this->belongsTo(Technician::class);
    }
}
