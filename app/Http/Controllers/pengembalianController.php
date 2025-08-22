<?php
namespace App\Http\Controllers;

use App\Models\pengembalian;
use App\Models\peminjaman;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

use function PHPUnit\Framework\returnSelf;

class pengembalianController extends Controller
{
    public function K1($id){
        $tgl_kembali = Carbon::now();
        $peminjaman = peminjaman::find($id);

        if(!$peminjaman){
            return response()->json(['status'=>false,'message'=>'Peminajaman tidak ditemukan!']);
        }

        $tenggat = Carbon::parse($peminjaman->tenggat);
        $denda = 0;

        if($tgl_kembali->greaterThan($tenggat)){
            $dlate=$tgl_kembali->diffInDays($tenggat);
            $denda = $dlate*1000;
        }

        $peminjaman->update([
            'status' => 'Kembali',
            'tgl_kembali'=>$tgl_kembali
        ]);

        $pengembalian = pengembalian::create([
            'id_peminjaman_buku'=>$peminjaman->id,
            'tgl_pengembalian'=>$tgl_kembali->format('Y-m-d H:i:s'),
            'denda'=>$denda,
            'status'=>'Kembali'
        ]);

        if($pengembalian){
            return Response()->json(['status'=>true, 'message'=>'Sukses mengembalikan buku', 'denda'=>$denda]);
        } else {
            return Response()->json(['status'=>false, 'message'=>'Gagal mengembalikan buku']);
        }
    }
    public function G2(){
        $dt=pengembalian::all();
        return response()->json($dt);
    }
}
