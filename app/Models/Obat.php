<?php

namespace App\Models;

use App\Models\TransaksiDetail;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Obat extends Model
{
    use HasFactory, SoftDeletes;
    
    protected $table = 'obats';
    protected $guarded = ['id'];

    /**
     * Get all of the details for the Obat
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function details(): HasMany
    {
        return $this->hasMany(TransaksiDetail::class, 'obat_id', 'id');
    }
}
