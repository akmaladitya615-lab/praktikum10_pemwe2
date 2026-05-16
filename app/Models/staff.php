<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'staff';

    // Kolom yang boleh diisi (PASTIKAN ADA 'name')
    protected $fillable = [
        'nip', 
        'nama',   // Harus 'name', bukan 'nama'
        'gender', 
        'alamat', 
        'email', 
        'foto'
    ];
}