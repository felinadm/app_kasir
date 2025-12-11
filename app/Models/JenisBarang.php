<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisBarang extends Model
{
    use HasFactory;
    //membuat variable tabel
    protected $table ='tb_jenis_barang';
    //menampilkan fill pada variabel tabel
    protected $fillable=[
        'nama_jenis',
    ];

    const CREATED_AT ='created_at';
    const UPDATED_AT='updated_at';
}
