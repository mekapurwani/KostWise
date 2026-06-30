<?php
namespace App\Http\Controllers;
use App\Models\Alternatif;
use Illuminate\Http\Request;

class AlternatifController extends Controller
{
    public function index()
    {
        $alternatif = Alternatif::orderBy('kode')->get();
        return view('alternatif.index', compact('alternatif'));
    }

    public function create()
    {
        return view('alternatif.form', ['item' => null]);
    }

    public function store(Request $request)
    {
         $request->validate([
        'kode'   => 'required|unique:alternatif,kode|max:10',
        'nama'   => 'required|max:100',
        'foto'   => 'nullable|url',
        'alamat' => 'nullable|max:200',
        ]);
        Alternatif::create($request->only('kode','nama','foto','alamat'));
        return redirect()->route('alternatif.index')
                        ->with('success', 'Alternatif berhasil ditambahkan!');
    }

    public function edit(Alternatif $alternatif)
    {
        return view('alternatif.form', ['item' => $alternatif]);
    }

    public function update(Request $request, Alternatif $alternatif)
    {
        $request->validate([
        'kode'   => 'required|max:10|unique:alternatif,kode,'.$alternatif->id,
        'nama'   => 'required|max:100',
        'foto'   => 'nullable|url',
        'alamat' => 'nullable|max:200',
        ]);
        $alternatif->update($request->only('kode','nama','foto','alamat'));
        return redirect()->route('alternatif.index')
                        ->with('success', 'Alternatif berhasil diperbarui!');
    }

    public function destroy(Alternatif $alternatif)
    {
        $alternatif->delete();
        return redirect()->route('alternatif.index')
                         ->with('success', 'Alternatif berhasil dihapus!');
    }
}