<?php

namespace App\Http\Controllers;

use App\Models\peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class peminjamanController extends Controller
{
    // Menambahkan Peminjaman
    public function P1(Request $req)
    {
        $validator = Validator::make($req->all(), [
            'id_siswa' => 'required|exists:siswa,id', // Pastikan id_siswa ada di tabel siswa
            'id_buku' => 'required|exists:buku,id',   // Pastikan id_buku ada di tabel buku
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false, 
                'errors' => $validator->errors()
            ]);
        }

        $tenggat = Carbon::now()->addDays(4);

        $save = peminjaman::create([
            'id_siswa' => $req->get('id_siswa'),
            'id_buku' => $req->get('id_buku'),
            'tgl_pinjam' => now(),
            'tgl_kembali' => $tenggat,
            'status' => 'Dipinjam',
        ]);

        if ($save) {
            return response()->json([
                'status' => true, 
                'message' => 'Sukses Menambah Peminjaman'
            ]);
        } else {
            return response()->json([
                'status' => false, 
                'message' => 'Gagal Menambah Peminjaman'
            ]);
        }
    }

    // Mengambil Daftar Peminjaman dengan Nama Siswa dan Judul Buku
    public function G1()
    {
        $data = peminjaman::join('siswa', 'peminjaman_buku.id_siswa', '=', 'siswa.id')
            ->join('buku', 'peminjaman_buku.id_buku', '=', 'buku.id')
            ->select(
                'peminjaman_buku.id',
                'siswa.nama',
                'buku.judul_buku',
                'peminjaman_buku.tgl_pinjam',
                'peminjaman_buku.tgl_kembali',
                'peminjaman_buku.status'
            )
            ->orderBy('peminjaman_buku.id', 'desc')
            ->get();

        return response()->json($data);
    }
}

