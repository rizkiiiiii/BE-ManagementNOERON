<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FinancialRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'tanggal',
        'kategori',
        'jumlah',
        'deskripsi',
        'created_by',
    ];

    // Relasi: Transaksi ini milik siapa?
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
