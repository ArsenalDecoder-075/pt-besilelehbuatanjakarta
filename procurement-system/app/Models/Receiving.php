<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB; // Tambahkan ini

class Receiving extends Model
{
    protected $primaryKey = 'receiving_id';

    protected $fillable = [
        'receiving_number',
        'po_id',
        'receiving_date',
        'warehouse_id',
        'status',
    ];

    public $timestamps = true;

    // Relationships
    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class, 'po_id');
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id');
    }

    // Method untuk mendapatkan details
    public function getDetailsAttribute()
    {
        return DB::table('receiving_details')
            ->where('receiving_id', $this->receiving_id)
            ->get();
    }

    // Method untuk menambah detail penerimaan
    public function addDetail($materialId, $quantityReceived)
    {
        return DB::table('receiving_details')->insert([
            'receiving_id' => $this->receiving_id,
            'material_id' => $materialId,
            'quantity_received' => $quantityReceived,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    // Method untuk menghitung total quantity received
    public function getTotalReceivedAttribute()
    {
        $total = DB::table('receiving_details')
            ->where('receiving_id', $this->receiving_id)
            ->select(DB::raw('SUM(quantity_received) as total'))
            ->first();

        return $total ? $total->total : 0;
    }

    // Update stock ketika receiving disimpan
    protected static function booted()
    {
        static::created(function ($receiving) {
            // Update stock otomatis (jika status COMPLETE)
            if ($receiving->status === 'COMPLETE') {
                $receiving->updateStock();
            }
        });

        static::updated(function ($receiving) {
            // Update stock jika status berubah ke COMPLETE
            if ($receiving->isDirty('status') && $receiving->status === 'COMPLETE') {
                $receiving->updateStock();
            }
        });
    }

    // Method untuk update stock
    public function updateStock()
    {
        $details = $this->details; // Menggunakan accessor yang sudah dibuat

        foreach ($details as $detail) {
            // Cek apakah stock sudah ada
            $existingStock = DB::table('stocks')
                ->where('warehouse_id', $this->warehouse_id)
                ->where('material_id', $detail->material_id)
                ->first();

            if ($existingStock) {
                // Update quantity
                DB::table('stocks')
                    ->where('warehouse_id', $this->warehouse_id)
                    ->where('material_id', $detail->material_id)
                    ->update([
                        'quantity' => DB::raw("quantity + {$detail->quantity_received}"),
                        'updated_at' => now(),
                    ]);
            } else {
                // Insert baru
                DB::table('stocks')->insert([
                    'warehouse_id' => $this->warehouse_id,
                    'material_id' => $detail->material_id,
                    'quantity' => $detail->quantity_received,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
