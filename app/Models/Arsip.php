<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Arsip extends Model
{
    protected $fillable = [
         'kode', 
        'no_kode', 
        'nama_arsip', 
        'file_arsip', 
        'tanggal_arsip', 
        'tanggal_pemusnahan', 
        'masa_retensi',
        ];
}