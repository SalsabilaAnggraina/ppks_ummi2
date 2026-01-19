<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Artikel extends Model
{
    use HasFactory;
    protected $table = 'artikel'; // Sesuaikan dengan nama tabel di phpMyAdmin
    protected $fillable = ['judul', 'deskripsi', 'foto'];
}