<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class buku extends Model
{
    
    protected $table = 'buku';
    protected $primarykey = 'id';
    public $timestamps = false;
    protected $fillable = ['judul_buku','penulis','penerbit','kategori','foto_buku'];
}
