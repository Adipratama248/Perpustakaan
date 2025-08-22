<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $table = 'siswa';
    protected $primarykey = 'id';
    public $timestamps = false;
    protected $fillable = ['nama','tgl_lahir','gender','alamat','no_tlp','id_kelas'];
}
