<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // Tambahkan ini

class TugasController extends Controller
{
    public function index()
    {
        // Mengambil semua data dari tabel 'tugas'
        $tugas = DB::table('tugas')->get();
        
        // Mengirim data ke view (kita buat view-nya nanti)
        return view('tugas.index', ['tugas' => $tugas]);
    }
}
