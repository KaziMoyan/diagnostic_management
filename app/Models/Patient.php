<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasFactory;

    // Optional: define fillable fields for mass assignment
    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'date_of_birth',
        'gender',
        // add other patient fields from your database
    ];

    // Optional: define relationships (if needed)
    public function prescriptions()
    {
        return $this->hasMany(Prescription::class);
    }
}
