<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\transaksi_peminjaman;

class peralatan extends Model
{
    use HasFactory;
    protected $table = 'peralatan';
    protected $fillable = ['kode_alat', 'nama_alat', 'kategori', 'stok', 'kondisi'];

    public function transaksi(): HasMany
    {
        return $this->hasMany(transaksi_peminjaman::class, 'peralatan_id');
    }
}
