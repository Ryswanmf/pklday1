<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    /**
     * index
     *
     * @return void
     */
    public function index() : View
    {
        $produks = Produk::latest()->paginate(10);
        return view('produk.index', compact('produks'));
    }

    /**
     * create
     *
     * @return void
     */
    public function create() : View
    {
        return view('produk.create');
    }

    /**
     * show
     *
     * @param  mixed $id
     * @return View
     */
    public function show(string $id): View
    {
        $produk = Produk::findOrFail($id);
        return view('produk.show', compact('produk'));
    }

    /**
     * store
     *
     * @param  mixed $request
     * @return void
     */
    public function store(Request $request) : RedirectResponse
    {
        $request->validate([
            'gambar'         => 'required|image|mimes:jpeg,jpg,png|max:2048',
            'nama_produk'    => 'required|min:5',
            'deskripsi'      => 'required|min:10',
            'harga'          => 'required|numeric',
            'stock'          => 'required|numeric'
        ]);

        $image = $request->file('gambar');
        $image->storeAs('produks', $image->hashName(), 'public');

        Produk::create([
            'gambar'         => $image->hashName(),
            'nama_produk'    => $request->nama_produk,
            'deskripsi'      => $request->deskripsi,
            'harga'          => $request->harga,
            'stock'          => $request->stock
        ]);

        return redirect()->route('produk.index')->with(['success' => 'Data Berhasil Disimpan!']);
    }

    /**
     * edit
     *
     * @param  mixed $id
     * @return void
     */
    public function edit(string $id) : View
    {
        $produk = Produk::findOrFail($id);
        return view('produk.edit', compact('produk'));
    }

    /**
     * update
     *
     * @param  mixed $request
     * @param  mixed $id
     * @return void
     */
    public function update(Request $request, $id) : RedirectResponse
    {
        $request->validate([
            'gambar'         => 'image|mimes:jpeg,jpg,png|max:2048',
            'nama_produk'    => 'required|min:5',
            'deskripsi'      => 'required|min:10',
            'harga'          => 'required|numeric',
            'stock'          => 'required|numeric'
        ]);

        $produk = Produk::findOrFail($id);
        if ($request->hasFile('gambar')) {

            $image = $request->file('gambar');
            $image->storeAs('produks', $image->hashName(), 'public');
            Storage::delete('public/produks/'.$produk->gambar);

            $produk->update([
                'gambar'         => $image->hashName(),
                'nama_produk'    => $request->nama_produk,
                'deskripsi'      => $request->deskripsi,
                'harga'          => $request->harga,
                'stock'          => $request->stock
            ]);

        } else {

            $produk->update([
                'nama_produk'    => $request->nama_produk,
                'deskripsi'      => $request->deskripsi,
                'harga'          => $request->harga,
                'stock'          => $request->stock
            ]);
        }

        return redirect()->route('produk.index')->with(['success' => 'Data Berhasil Diubah!']);
    }

    /**
     * destroy
     *
     * @param  mixed $id
     * @return void
     */
    public function destroy($id) : RedirectResponse
    {
        $produk = Produk::findOrFail($id);
        Storage::delete('public/produks/'.$produk->gambar);
        $produk->delete();
        return redirect()->route('produk.index')->with(['success' => 'Data Berhasil Dihapus!']);
    }
}