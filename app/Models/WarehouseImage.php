<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class WarehouseImage extends Model
{
    use HasFactory;

    protected $fillable = ['warehouse_id', 'image_path'];

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }
}
