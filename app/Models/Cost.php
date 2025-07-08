<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cost extends Model
{
    use HasFactory;

    public static $paymentArray = ['Cash','Bkash','Nagad','Bank'];
    public function category()
    {
        return $this->belongsTo(CostCategory::class, 'cost_category_id', 'id');
    }     public function costCategory()
    {
        return $this->belongsTo(CostCategory::class, 'cost_category_id', 'id');
    }
    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id', 'id');
    }

    public function reeferBy()
    {
        return $this->belongsTo(Reefer::class, 'refer_id', 'id');
    }
    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }
}
