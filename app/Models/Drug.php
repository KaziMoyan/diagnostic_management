<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Drug extends Model
{
    use HasFactory;

    protected $fillable = [
      
       
        'reefer_id',
        'prescription_id',
        'name',
        'dosage',
        'frequency',
        'duration',
        'instructions',
    ];

    // A drug belongs to one prescription
    public function prescription()
    {
        return $this->belongsTo(Prescription::class);
    }
}
