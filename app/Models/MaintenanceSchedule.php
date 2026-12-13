<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MaintenanceSchedule extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'vehicle_id',
        'title',
        'description',
        'scheduled_date',
        'completed_date',
        'odometer',
        'status',
        'estimated_cost',
        'actual_cost',
        'notes',
    ];

    protected $casts = [
        'scheduled_date' => 'date:Y-m-d',
        'completed_date' => 'date:Y-m-d',
    ];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }
}
