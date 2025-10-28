<?php

namespace App\Http\Controllers;
use App\Models\Tamu;
use Illuminate\Http\Request;

class TamuController extends Controller
{
    public function formTamu()
    {
        return view('formTamu');
    }

    public function simpanTamu  (Request $request)
    {
        Tamu::create([
            'nama' => $request->nama,
            'no_kamar' => $request->no_kamar,
            'tanggal_checkin' => $request->tanggal_checkin,
            'tanggal_checkout' => $request->tanggal_checkout,
            'status_pembayaran' => $request->status_pembayaran,
        ]);

        return "Data Tamu berhasil disimpan!";
    }

    public function daftarTamu()
    {
        $data = Tamu::all();
        return view('tamu', ['tamu' => $data]);
    }
}
