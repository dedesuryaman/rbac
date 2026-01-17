<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama', 'nomor_kontrak', 'nilai_kontrak', 'kode', 'deskripsi', 'opd_id', 'tanggal_mulai' , 'tanggal_selesai' ,'status', 'created_by'
    ];

    public function opd()
    {
        return $this->belongsTo(Opd::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
