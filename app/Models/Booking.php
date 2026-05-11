<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'patient_id',
        'doctor_id',
        'booking_date',
        'status',
    ];
    public function patient() {
        return $this->belongsTo(Patient::class, 'patient_id');
    }
    public function doctor() {
        return $this->belongsTo(Doctor::class, 'doctor_id');
    }
}
