<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Warehouse extends Model
{
    protected $primaryKey = 'warehouse_id'; // Sangat Penting
    protected $fillable = ['warehouse_code', 'warehouse_name', 'location'];
    public $timestamps = true;

    public function stocks()
    {
        return $this->hasMany(Stock::class, 'warehouse_id');
    }
}