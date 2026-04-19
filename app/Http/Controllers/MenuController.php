<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // Penting: Tambahkan ini untuk akses database

class MenuController extends Controller
{
    public function index()
    {
        $menu = \DB::table('menus')->get();
        // Arahkan ke folder 'tugas' dan file 'index'
        return view('tugas.index', compact('menu')); 
    }

    public function store(Request $request)
    {
        // Menyimpan data dari form ke database
        DB::table('menus')->insert([
            'nama_menu' => $request->nama_menu,
            'harga' => $request->harga,
        ]);

        return redirect()->route('menu.index')->with('success', 'Menu berhasil ditambah!');
    }

    // Menghapus data
public function destroy($id)
{
    DB::table('menus')->where('id', $id)->delete();
    return redirect()->route('menu.index')->with('success', 'Menu berhasil dihapus!');
}

// Menampilkan form edit (opsional: nanti buat view-nya)
public function edit($id)
{
    $menu = DB::table('menus')->where('id', $id)->first();
    return view('tugas.edit', compact('menu'));
}

// Proses update
public function update(Request $request, $id)
{
    DB::table('menus')->where('id', $id)->update([
        'nama_menu' => $request->nama_menu,
        'harga' => $request->harga,
    ]);
    return redirect()->route('menu.index')->with('success', 'Menu berhasil diupdate!');
}
}