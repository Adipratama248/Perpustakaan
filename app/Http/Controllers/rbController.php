<?php

namespace App\Http\Controllers;
use App\Models\rb;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class rbController extends Controller
{  
    public function p1(Request $req){
        $validator = Validator::make($req->all(),[
            'id_siswa' => 'required',
            'nama_ruang' => 'required',
            'petugas' => 'required',
            'jenis_buku' => 'required'
        ]);
        if($validator->fails()){
            return Response()->json($validator->errors()->toJson());
        }

        $save = rb::create([
            'id_siswa'    =>$req->get('id_siswa'),
            'nama_ruang'        =>$req->get('nama_ruang'),
            'petugas'        =>$req->get('petugas'),
            'jenis_buku'        =>$req->get('jenis_buku'),
        ]);
        if($save){
            return Response()->json(['status'=>true, 'message' => 'Sukses meminjam']);
        }else {
            return Response()->json(['status'=>false, 'message' => 'Gagal meminjam']);
     }
    }

    public function gr1(){
        $dt=rb::join('siswa','ruang_baca.id_siswa','=','siswa.id')->get();
        return response()->json($dt);
    }

    public function s1($id) {

        $dr = rb::find($id);
        return response()->json($dr);
    }

    public function up1(Request $req, $id){
        $validator = Validator::make($req->all(),[
            'id_siswa' => 'required',
            'nama_ruang' => 'required',
            'petugas' => 'required',
            'jenis_buku' => 'required'
        ]);
        if($validator->fails()){
            return response()->json($validator->errors(),400);
        }
        $rb = rb::find($id);
        if(!$rb) {
            return response()->json(['status'=>false, 'message'=>'Ruang baca tidak ditemukan'],404);
        }
        $rb->update($req->only([
            'is_siswa','nama_ruang','petugas','jenis_buku'
        ]));
        return response()->json(['status'=>true, 'message'=> 'Ruang baca berhasil diupdate']);

    }

    public function d1($id){
        $rb = rb::find($id);

        if(!$rb) {
            return response()->json(['status'=>false, 'message'=> "Ruang baca dengan id $id tidak ditemukan"],404);
        }

        $rb->delete();

        return response()->json(['status'=>true, 'message'=>'Ruang baca berhasil dihapus']);
    }
}
