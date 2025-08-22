<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;

class BukuController extends Controller
{
    public function createbuku(Request $req)
    {
        $validator = Validator::make($req->all(),[
            'judul_buku' => 'required',
            'penulis' => 'required',
            'penerbit' => 'required',
            'kategori' => 'required',
            'foto_buku' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);
        if($validator->fails()){
            return Response()->json($validator->errors()->toJson());
        }

        if ($req->hasFile('foto_buku')) {
            $file = $req->file('foto_buku');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $filename);
            $foto_buku = 'uploads/' . $filename;
        }   else {
            $foto_buku = null;
        }   
        

        $save = Buku::create([
            'judul_buku'    =>$req->get('judul_buku'),
            'penulis'        =>$req->get('penulis'),
            'penerbit'        =>$req->get('penerbit'),
            'kategori'      =>$req->get('kategori'),
            'foto_buku' => $foto_buku,
        ]);
        if($save){
            return Response()->json(['status'=>true, 'message' => 'Sukses update buku']);
        }else {
            return Response()->json(['status'=>false, 'message' => 'Gagal update buku']);
     }

    }

    public function deletebuku($id_buku){
        $buku = Buku::find(id: $id_buku);

        if(!$buku) {
            return response()->json(['status'=>false, 'message'=> "Buku dengan id $id_buku tidak ditemukan"],404);
        }

        $buku->delete();

        return response()->json(['status'=>true, 'message'=>'Buku berhasil dihapus']);
    }

        public function updatebuku(Request $req, $id)
    {

        $validaator = Validator::make($req->all(), [
            'judul_buku' => 'required',
            'penulis' => 'required',
            'penerbit' => 'required',
            'kategori' => 'required',
            'foto_buku' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    ]);

    if($validaator->fails()){
        return response()->json($validaator->errors(),400);
    }

    $buku = Buku::find($id);
    if (!$buku) {
        return response()->json(['status' => false, 'message' => 'Buku tidak ditemukan'], 404);
    }

        // Perbarui Data Buku
        $buku->judul_buku = $req->judul_buku;
        $buku->penulis    = $req->penulis;
        $buku->penerbit   = $req->penerbit;
        $buku->kategori   = $req->kategori;

        // Cek apakah ada foto baru
        if ($req->hasFile('foto_buku')) {
            // Hapus foto lama jika ada
            if ($buku->foto_buku) {
                $oldImagePath = public_path($buku->foto_buku);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }

            // Upload foto baru
            $file = $req->file('foto_buku');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $filename);
            $buku->foto_buku = 'uploads/' . $filename;
        }

        $buku->save();

        return response()->json([
            'status'  => true,
            'message' => 'Buku berhasil diperbarui',
            'buku'    => $buku
        ]);
    }

    public function show($id) {
        $buku = Buku::find($id);
        if (!$buku) {
            return response()->json(['status' => false, 'message' => 'Buku tidak ditemukan'], 404);
        }
        return response()->json($buku);
    }

    public function index()
    {
        // Menggunakan Eloquent
        $buku = Buku::all();
        return response()->json($buku);
    }

}
