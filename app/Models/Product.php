<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    protected $table='products';
    protected $fillable=['id','category_id','name','description','price'];
    public function cagegory()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }
}
