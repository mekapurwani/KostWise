<?php
namespace App\Http\Controllers;
use App\Models\Kriteria;
use Illuminate\Http\Request;

class KriteriaController extends Controller
{
    public function index()
    {
        $kriteria = Kriteria::orderBy('kode')->get();
        return view('kriteria.index', compact('kriteria'));
    }

    public function create()
    {
        return view('kriteria.form', ['item' => null]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode'  => 'required|unique:kriteria,kode|max:10',
            'nama'  => 'required|max:100',
            'tipe'  => 'required|in:cost,benefit',
            'bobot' => 'required|integer|min:1|max:10',
        ]);
        Kriteria::create($request->only('kode','nama','tipe','bobot'));
        return redirect()->route('kriteria.index')
                         ->with('success', 'Kriteria berhasil ditambahkan!');
    }

    public function edit(Kriteria $kriteria)
    {
        return view('kriteria.form', ['item' => $kriteria]);
    }

    public function update(Request $request, Kriteria $kriteria)
    {
        $request->validate([
            'kode'  => 'required|max:10|unique:kriteria,kode,'.$kriteria->id,
            'nama'  => 'required|max:100',
            'tipe'  => 'required|in:cost,benefit',
            'bobot' => 'required|integer|min:1|max:10',
        ]);
        $kriteria->update($request->only('kode','nama','tipe','bobot'));
        return redirect()->route('kriteria.index')
                         ->with('success', 'Kriteria berhasil diperbarui!');
    }

    public function destroy(Kriteria $kriteria)
    {
        $kriteria->delete();
        return redirect()->route('kriteria.index')
                         ->with('success', 'Kriteria berhasil dihapus!');
    }
}