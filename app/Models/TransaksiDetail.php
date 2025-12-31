<?php

namespace App\Models;

use App\Models\Obat;
use App\Models\Transaksi;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TransaksiDetail extends Model
{
    use HasFactory;
    protected $table = 'transaksi_details';
    protected $guarded = ['id'];

    /**
     * Get the user that owns the TransaksiDetail
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function obat(): BelongsTo
    {
        return $this->belongsTo(Obat::class, 'obat_id', 'id');
    }

    /**
     * Get the transaksi that owns the TransaksiDetail
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function transaksi(): BelongsTo
    {
        return $this->belongsTo(Transaksi::class);
    }

    public static function booted()
    {
        static::created(function ($detail){
            $detail->obat()->decrement('stok', $detail->qty);
        });

        static::deleted(function ($detail){
            $detail->obat()->increment('stok', $detail->qty);
        });
    }
}
