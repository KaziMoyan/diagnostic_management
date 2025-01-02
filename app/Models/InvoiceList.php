<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvoiceList extends Model
{
    use HasFactory;

    protected $table = 'invoice_lists';
    protected $fillable = [
        'invoice_id',
        'product_id',
        'price',
        'refer_fee'
    ];
    public static $statusArray = ['Pending', 'Processing', 'Complete', 'Rejected'];
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }
}
