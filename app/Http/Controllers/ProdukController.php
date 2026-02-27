<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function create(){
        return view('produk.create');
    }

    public function data(Request $request) {
        Produk::create($request->all());
        return redirect('/produk');
    }

    public function index(){
        $data = Produk::all();
        return view('produk.index', ['data' => $data]);
    }

    public function edit($id){
        $data = Produk::find($id); // mengambil data berdasarkan id
        return view('produk.edit', ['data' => $data]);
    }

    public function update(Request $request, $id){
        Produk::where('id', $id)->update([
            'nama_produk' => $request->nama_produk,
            'harga' => $request->harga,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect('/produk');
    }

    // Tambahkan:
    public function destroy($id){
        $product = Produk::find($id);
        $product->delete();
        
        return redirect('/produk');
    }
}

