<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Warehouse extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'description', 'size', 'price', 'location', 'contact_line', 'contact_phone'
    ];

    public function images()
    {
        return $this->hasMany(WarehouseImage::class);
    }
}
