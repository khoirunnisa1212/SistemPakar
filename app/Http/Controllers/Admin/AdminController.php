<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\KondisiSosial;
use App\Models\KategoriKelayakan;
use App\Models\RiwayatPenilaian;
use App\Models\Rule;

class AdminController extends Controller
{
    /* ===================== DASHBOARD ===================== */
    public function dashboard()
    {
        return view('admin.dashboard');
    }

    /* ===================== KONDISI SOSIAL ===================== */
    public function kondisiIndex()
    {
        $kondisi = KondisiSosial::all();
        return view('admin.kondisi.index', compact('kondisi'));
    }

    public function kondisiCreate()
    {
        return view('admin.kondisi.create');
    }

    public function kondisiStore(Request $request)
    {
        KondisiSosial::create($request->all());
        return redirect()->route('admin.kondisi.index');
    }

    public function kondisiEdit($id)
    {
        $kondisi = KondisiSosial::findOrFail($id);
        return view('admin.kondisi.edit', compact('kondisi'));
    }

    public function kondisiUpdate(Request $request, $id)
    {
        KondisiSosial::findOrFail($id)->update($request->all());
        return redirect()->route('admin.kondisi.index');
    }

    public function kondisiDestroy($id)
    {
        KondisiSosial::destroy($id);
        return back();
    }

    /* ===================== KATEGORI ===================== */
    public function kategoriIndex()
    {
        $kategori = KategoriKelayakan::all();
        return view('admin.kategori.index', compact('kategori'));
    }

    public function kategoriCreate()
    {
        return view('admin.kategori.create');
    }

    public function kategoriStore(Request $request)
    {
        KategoriKelayakan::create($request->all());
        return redirect()->route('admin.kategori.index');
    }

    public function kategoriEdit($id)
    {
        $kategori = KategoriKelayakan::findOrFail($id);
        return view('admin.kategori.edit', compact('kategori'));
    }

    public function kategoriUpdate(Request $request, $id)
    {
        KategoriKelayakan::findOrFail($id)->update($request->all());
        return redirect()->route('admin.kategori.index');
    }

    public function kategoriDestroy($id)
    {
        KategoriKelayakan::destroy($id);
        return back();
    }

    /* ===================== RULE FORWARD CHAINING ===================== */
    public function ruleIndex()
    {
        $kondisi  = KondisiSosial::all();
        $kategori = KategoriKelayakan::all();

        $rules = Rule::all()->groupBy('kategori_kode')
                 ->map(fn($r)=>$r->pluck('kondisi_kode')->toArray());

        return view('admin.rule.index', compact('kondisi','kategori','rules'));
    }

    public function ruleStore(Request $request)
    {
        Rule::truncate();

        foreach($request->rule ?? [] as $kategori => $kondisi){
            foreach($kondisi as $k){
                Rule::create([
                    'kategori_kode'=>$kategori,
                    'kondisi_kode'=>$k
                ]);
            }
        }
        return back()->with('success','Rule berhasil disimpan');
    }

    public function riwayatIndex()
    {
        $riwayat = RiwayatPenilaian::latest()->get();
        return view('admin.pemohon.index', compact('riwayat'));
    }

}
