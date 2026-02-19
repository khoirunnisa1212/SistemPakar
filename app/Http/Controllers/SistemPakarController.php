<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KondisiSosial;
use App\Models\KategoriKelayakan;
use App\Models\Rule;
use App\Models\RiwayatPenilaian;
use App\Mail\HasilMail;
use Illuminate\Support\Facades\Mail;

class SistemPakarController extends Controller
{
    /**
     * HALAMAN INDEX / LANDING
     */
    public function index()
    {
        return view('user.index');
    }

    /**
     * FORM INPUT KONDISI SOSIAL
     */
    public function form()
    {
        $kondisi = KondisiSosial::all();
        return view('user.form', compact('kondisi'));
    }

    /**
     * PROSES SISTEM PAKAR (FORWARD CHAINING)
     * HASIL DITAMPILKAN DI HALAMAN TERPISAH
     */
    public function proses(Request $request)
    {
        $request->validate([
            'nama'    => 'required|string',
            'email'   => 'required|email',
            'kondisi' => 'required|array|min:1'
        ]);

        // Fakta dari user
        $fakta = $request->kondisi;

        // Ambil rule
        $rules = Rule::all()->groupBy('kategori_kode');

        if ($rules->isEmpty()) {
            return back()->withErrors(
                'Rule belum diinput oleh admin.'
            );
        }

        $hasil = [];

foreach ($rules as $kodeKategori => $ruleKategori) {

    // Ambil semua kode kondisi dalam rule kategori ini
    $ruleKondisi = $ruleKategori->pluck('kondisi_kode')->toArray();

    $valid = true;

    // 1️⃣ Semua kondisi rule WAJIB dijawab "ya"
    foreach ($ruleKondisi as $kode) {
        if (
            !isset($fakta[$kode]) ||
            $fakta[$kode] !== 'ya'
        ) {
            $valid = false;
            break;
        }
    }

    // 2️⃣ Tidak boleh ada "ya" di luar rule
    foreach ($fakta as $kode => $jawaban) {
        if (
            $jawaban === 'ya' &&
            !in_array($kode, $ruleKondisi)
        ) {
            $valid = false;
            break;
        }
    }

    if ($valid) {
        $hasil[$kodeKategori] = count($ruleKondisi);
    }
}


        // JIKA TIDAK ADA RULE YANG TERPENUHI
        if (empty($hasil)) {
            return back()->withErrors(
                'Kondisi yang dipilih tidak memenuhi syarat kelayakan bantuan sosial.'
            );
        }

        // Ambil kategori yang lolos
        $kodeTerpilih = array_key_first($hasil);

        $kategori = KategoriKelayakan::where('kode', $kodeTerpilih)->first();

        if (!$kategori) {
            return back()->withErrors(
                'Kategori kelayakan belum dibuat oleh admin.'
            );
        }

        // SIMPAN DATA KE SESSION (UNTUK HASIL & EMAIL)
        session([
            'nama'         => $request->nama,
            'email_tujuan' => $request->email,
            'kategori_id'  => $kategori->id
        ]);

        RiwayatPenilaian::create([
            'nama'           => $request->nama,
            'email'          => $request->email,
            'kategori_kode'  => $kategori->kode,
            'kategori_nama'  => $kategori->nama,
        ]);

        // TAMPILKAN HALAMAN HASIL
        return view('user.hasil', compact('kategori'));
    }

    /**
     * KIRIM EMAIL HASIL
     */
    public function kirimEmail()
    {
        if (!session()->has('kategori_id') || !session()->has('email_tujuan')) {
            return redirect()->route('user.form')
                ->with('error', 'Silakan lakukan penilaian terlebih dahulu.');
        }

        $kategori = KategoriKelayakan::find(
            session('kategori_id')
        );

        if (!$kategori) {
            return redirect()->route('user.form')
                ->with('error', 'Data kategori tidak ditemukan.');
        }

        Mail::to(session('email_tujuan'))
            ->send(new HasilMail($kategori));

        return redirect()
            ->route('user.form')
            ->with('success', 'Hasil kelayakan berhasil dikirim ke email.');
    }
}
