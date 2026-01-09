<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PerformanceRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'judul_pekerjaan',
        'deskripsi_pekerjaan',
        'status',
        'tanggal_mulai',
        'tanggal_selesai',
    ];

    // Relasi: Data kinerja ini milik satu User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
