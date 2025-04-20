<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prescription extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',       
        'doctor_id',
        'notes',
        'date',
        'investigation',
        'diagnosis',
    ];
    

    // A prescription belongs to a patient
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    

    // A prescription belongs to a doctor
    public function doctor()
    {
        return $this->belongsTo(Doctor::class, 'reefer_id');
    }
    
    // A prescription has many drugs
    public function drugs()
    {
        return $this->hasMany(Drug::class);
    }
}
