<?php

namespace App\Http\Controllers;

use App\Models\Jajanan629;
use Illuminate\Http\Request;

class Jajanan629Controller extends Controller
{
    public function dashboard()
    {
        $totalMenu     = Jajanan629::count();
        $totalStok     = Jajanan629::sum('stok');
        $menuTersedia  = Jajanan629::where('status_produk', 'Tersedia')->count();
        $menuHabis     = Jajanan629::where('status_produk', 'Habis')->count();
        $menuTerbaru   = Jajanan629::latest()->take(5)->get();

        return view('jajanan.dashboard', compact(
            'totalMenu',
            'totalStok',
            'menuTersedia',
            'menuHabis',
            'menuTerbaru'
        ));
    }

    public function index()
    {
        $jajanans = Jajanan629::latest()->paginate(10);
        return view('jajanan.index', compact('jajanans'));
    }

    public function create()
    {
        return view('jajanan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_menu'     => 'required|unique:jajanan629s,kode_menu|max:20',
            'nama_jajanan'  => 'required|string|max:100',
            'kategori'      => 'required|in:Jajanan Basah,Jajanan Kering,Gorengan,Minuman,Paket Hampers',
            'harga'         => 'required|integer|min:500',
            'stok'          => 'required|integer|min:0',
            'status_produk' => 'required|in:Tersedia,Habis,Pre-Order',
            'keterangan'    => 'nullable|string|max:255',
        ]);

        Jajanan629::create($validated);
        return redirect()->route('jajanan.index')->with('success', 'Data menu Aneka Jajanan 629 berhasil ditambahkan.');
    }

    public function edit(Jajanan629 $jajanan)
    {
        return view('jajanan.edit', compact('jajanan'));
    }

    public function update(Request $request, Jajanan629 $jajanan)
    {
        $validated = $request->validate([
            'kode_menu'     => 'required|max:20|unique:jajanan629s,kode_menu,' . $jajanan->id,
            'nama_jajanan'  => 'required|string|max:100',
            'kategori'      => 'required|in:Jajanan Basah,Jajanan Kering,Gorengan,Minuman,Paket Hampers',
            'harga'         => 'required|integer|min:500',
            'stok'          => 'required|integer|min:0',
            'status_produk' => 'required|in:Tersedia,Habis,Pre-Order',
            'keterangan'    => 'nullable|string|max:255',
        ]);

        $jajanan->update($validated);
        return redirect()->route('jajanan.index')->with('success', 'Data menu Aneka Jajanan 629 berhasil diperbarui.');
    }

    public function destroy(Jajanan629 $jajanan)
    {
        $jajanan->delete();
        return redirect()->route('jajanan.index')->with('success', 'Data menu Aneka Jajanan 629 berhasil dihapus.');
    }
}