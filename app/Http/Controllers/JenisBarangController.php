<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JenisBarang;//untuk memanggil model

class JenisBarangController extends Controller
{
    public function index()
    {
        $data = array(
            'title' => 'Jenis Barang',
            'data_jenis' => JenisBarang::all(),
        );
        return view('backend.admin.jenisbarang.list',$data);
    }

    public function store(Request $request)
    {
        JenisBarang::create([
            'nama_jenis' => $request->nama_jenis,
        ]);
        return redirect('/jenis-barang')->with('success', 'Data berhasil disimpan.');
    }

    public function update(Request $request, $id)
    {
        JenisBarang::where('id',$id)
            ->where('id', $id)
                ->update([
                    'nama_jenis' => $request->nama_jenis,
                ]);
                return redirect('/jenis-barang')->with('success', 'Data berhasil diupdate.');
    }

    public function destroy($id)
    {
        JenisBarang::where('id',$id)->delete();
        return redirect('/jenis-barang')->with('success', 'Data berhasil dihapus.');
    }
}
