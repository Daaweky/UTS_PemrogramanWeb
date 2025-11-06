<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FrameController extends Controller
{
    public function index()
    {
        // Data bisa dari database, request, atau manual
        $nama = "Diki Pramadhan";
        $alamat = "Jl. Merdeka No. 45, Bandung";

        // Kirim ke view
        return view('frame', compact('nama', 'alamat'));
    }
}
