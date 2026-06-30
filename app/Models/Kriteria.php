<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Kriteria extends Model
{
    protected $table = 'kriteria';  // ← tambahkan ini
    protected $fillable = ['kode', 'nama', 'tipe', 'bobot'];
}
