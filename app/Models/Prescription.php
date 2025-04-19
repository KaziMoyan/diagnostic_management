<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prescription extends Model
{
    use HasFactory;

    protected $fillable = [
        'branch_id',
        'reefer_id',
        'investigation',
        'diagnosis'
    ];

    // A prescription belongs to a patient
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    // A prescription belongs to a doctor
    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    // A prescription has many drugs
    public function drugs()
    {
        return $this->hasMany(Drug::class);
    }
}
