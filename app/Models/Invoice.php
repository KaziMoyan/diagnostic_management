<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $table = 'invoices';
    protected $fillable = [
        'customer_id',
        'invoice_number',
        'discount_percent',
        'payment_type',
        'Cash',
    ];

    public static $paymentArray = ['Cash'];
}
