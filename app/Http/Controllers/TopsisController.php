<?php
namespace App\Http\Controllers;
use App\Models\Alternatif;
use App\Models\Kriteria;
use Illuminate\Http\Request;
use App\Exports\TopsisExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
class TopsisController extends Controller
{
    public function index()
    {
        $alternatif = Alternatif::orderBy('kode')->get();
        $kriteria   = Kriteria::orderBy('kode')->get();
        return view('topsis.index', compact('alternatif','kriteria'));
    }

    public function hitung(Request $request)
    {
        $alternatif = Alternatif::orderBy('kode')->get();
        $kriteria   = Kriteria::orderBy('kode')->get();

        $n = count($alternatif);
        $p = count($kriteria);

        // Ambil nilai matriks dari form
        $mat = [];
        foreach ($alternatif as $i => $alt) {
            foreach ($kriteria as $j => $krit) {
                $mat[$i][$j] = (float) $request->input("matriks.{$alt->kode}.{$j}", 1);
            }
        }

        // 1. Normalisasi bobot
        $totalBobot = $kriteria->sum('bobot');
        $w = $kriteria->map(fn($k) => $k->bobot / $totalBobot)->toArray();

        // 2. Matriks R
        $sqSum = array_fill(0, $p, 0);
        for ($j = 0; $j < $p; $j++)
            for ($i = 0; $i < $n; $i++)
                $sqSum[$j] += $mat[$i][$j] ** 2;

        $R = [];
        for ($i = 0; $i < $n; $i++)
            for ($j = 0; $j < $p; $j++)
                $R[$i][$j] = $mat[$i][$j] / sqrt($sqSum[$j]);

        // 3. Matriks Y
        $Y = [];
        for ($i = 0; $i < $n; $i++)
            for ($j = 0; $j < $p; $j++)
                $Y[$i][$j] = $R[$i][$j] * $w[$j];

        // 4. Solusi ideal
        $Apos = []; $Aneg = [];
        for ($j = 0; $j < $p; $j++) {
            $kolom = array_column($Y, $j);
            $tipe  = $kriteria[$j]->tipe;
            $Apos[$j] = $tipe === 'cost' ? min($kolom) : max($kolom);
            $Aneg[$j] = $tipe === 'cost' ? max($kolom) : min($kolom);
        }

        // 5. Jarak & preferensi
        $Dpos=[]; $Dneg=[]; $V=[];
        for ($i = 0; $i < $n; $i++) {
            $dp = sqrt(array_sum(array_map(fn($j)=>($Y[$i][$j]-$Apos[$j])**2, range(0,$p-1))));
            $dn = sqrt(array_sum(array_map(fn($j)=>($Y[$i][$j]-$Aneg[$j])**2, range(0,$p-1))));
            $Dpos[$i]=$dp; $Dneg[$i]=$dn;
            $V[$i] = ($dp + $dn) > 0 ? $dn / ($dp + $dn) : 0;
        }

        // 6. Ranking
        $ranking = range(0, $n-1);
        usort($ranking, fn($a,$b) => $V[$b] <=> $V[$a]);

        return view('topsis.hasil', compact(
            'alternatif','kriteria','mat','w','R','Y',
            'Apos','Aneg','Dpos','Dneg','V','ranking'
        ));
    }
    
    private function hitungUlang(Request $request)
    {
        $alternatif = Alternatif::orderBy('kode')->get();
        $kriteria   = Kriteria::orderBy('kode')->get();

        $matriksDefault = [
            'A1' => [2, 1, 4, 4, 4],
            'A2' => [3, 1, 4, 3, 3],
            'A3' => [4, 1, 2, 3, 3],
            'A4' => [3, 4, 3, 3, 3],
            'A5' => [3, 2, 5, 4, 3],
        ];

        $n = count($alternatif);
        $p = count($kriteria);

        $mat = [];
        foreach ($alternatif as $i => $a) {
            $mat[$i] = $matriksDefault[$a->kode] ?? array_fill(0, $p, 3);
        }

        $totalBobot = $kriteria->sum('bobot');
        $w = $kriteria->map(fn($k) => $k->bobot / $totalBobot)->toArray();

        $sqSum = array_fill(0, $p, 0);
        for ($j = 0; $j < $p; $j++)
            for ($i = 0; $i < $n; $i++)
                $sqSum[$j] += $mat[$i][$j] ** 2;

        $R = [];
        for ($i = 0; $i < $n; $i++)
            for ($j = 0; $j < $p; $j++)
                $R[$i][$j] = $sqSum[$j] > 0 ? $mat[$i][$j] / sqrt($sqSum[$j]) : 0;

        $Y = [];
        for ($i = 0; $i < $n; $i++)
            for ($j = 0; $j < $p; $j++)
                $Y[$i][$j] = $R[$i][$j] * $w[$j];

        $Apos = []; $Aneg = [];
        for ($j = 0; $j < $p; $j++) {
            $kolom = array_column($Y, $j);
            $tipe  = $kriteria[$j]->tipe;
            $Apos[$j] = $tipe === 'cost' ? min($kolom) : max($kolom);
            $Aneg[$j] = $tipe === 'cost' ? max($kolom) : min($kolom);
        }

        $V = [];
        for ($i = 0; $i < $n; $i++) {
            $dp = sqrt(array_sum(array_map(fn($j)=>($Y[$i][$j]-$Apos[$j])**2, range(0,$p-1))));
            $dn = sqrt(array_sum(array_map(fn($j)=>($Y[$i][$j]-$Aneg[$j])**2, range(0,$p-1))));
            $V[$i] = ($dp+$dn) > 0 ? $dn / ($dp+$dn) : 0;
        }

        $ranking = range(0, $n-1);
        usort($ranking, fn($a,$b) => $V[$b] <=> $V[$a]);

        $hasil = [];
        $ket = ['Sangat Baik','Baik','Baik','Cukup','Kurang'];
        foreach ($ranking as $urut => $i) {
            $hasil[] = [
                $urut + 1,
                $alternatif[$i]->kode,
                $alternatif[$i]->nama,
                round($V[$i], 4),
                $ket[$urut] ?? '-',
            ];
        }

        return $hasil;
    }

    public function exportExcel(Request $request)
    {
        $data = $this->hitungUlang($request);
        return Excel::download(new TopsisExport($data), 'hasil-topsis-kostwise.xlsx');
    }

    public function exportPdf(Request $request)
    {
        $data = $this->hitungUlang($request);
        $pdf = Pdf::loadView('topsis.export-pdf', ['data' => $data]);
        return $pdf->download('hasil-topsis-kostwise.pdf');
    }
}