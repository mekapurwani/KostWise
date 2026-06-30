<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Alternatif extends Model
{
    protected $table = 'alternatif';  // ← tambahkan ini
    protected $fillable = ['kode', 'nama', 'foto', 'alamat'];
}
