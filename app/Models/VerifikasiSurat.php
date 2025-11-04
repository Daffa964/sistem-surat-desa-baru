<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VerifikasiSurat extends Model
{
    use HasFactory;

    protected $table = 'verifikasi_surat';

    protected $fillable = [
        'pengajuan_surat_id',
        'user_id',
        'status_verifikasi',
        'catatan',
    ];

    /**
     * Relasi ke PengajuanSurat (Verifikasi ini milik 1 pengajuan)
     */
    public function pengajuanSurat()
    {
        return $this->belongsTo(PengajuanSurat::class, 'pengajuan_surat_id');
    }

    /**
     * Relasi ke User (Siapa yang memverifikasi)
     */
    public function verifikator()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}