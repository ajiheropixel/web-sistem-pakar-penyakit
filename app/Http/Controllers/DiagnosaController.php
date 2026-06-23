<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penyakit;
use App\Models\Gejala;
use App\Models\BasisPengetahuan;

class DiagnosaController extends Controller
{
    public function index()
    {
        $gejalas = Gejala::all();
        $gejalaTerpilih = session('gejala_terpilih', []); 
        return view('diagnosa', compact('gejalas', 'gejalaTerpilih'));
    }

    public function hitung(Request $request)
    {
        $gejalaUser = $request->input('gejala_ids', []);
        
        if (empty($gejalaUser)) {
            return back()->withErrors(['gejala_ids' => 'Silakan pilih setidaknya satu gejala terlebih dahulu!']);
        }

        session(['gejala_terpilih' => $gejalaUser]);

        $semuaPenyakit = Penyakit::all();
        $hasilRaw = [];

        foreach ($semuaPenyakit as $p) {
            $probabilitas = (float)$p->nilai_prior;
            $adaGejalaCocok = false;

            foreach ($gejalaUser as $gId) {
                $data = BasisPengetahuan::where('penyakit_id', $p->id)
                                        ->where('gejala_id', $gId)
                                        ->first();
                
                if ($data) {
                    $bobot = $data->nilai_bobot;
                    $adaGejalaCocok = true;
                } else {
                    $bobot = 0.01;
                }
                
                $probabilitas *= $bobot;
            }
            
            $hasilRaw[] = [
                'nama' => $p->nama_penyakit, 
                'skor' => $probabilitas,
                'terkait' => $adaGejalaCocok
            ];
        }

        // Urutkan dari skor tertinggi
        $hasilSorted = collect($hasilRaw)->sortByDesc('skor')->values();

        // Filter hasil yang probabilitasnya di atas atau sama dengan 5% (0.05)
        $hasil = $hasilSorted->filter(function($i) {
            return $i['skor'] >= 0.05;
        });
        
        $gejalaDisarankan = [];
        $penyakitTerkait = collect(); 
        $pesan = "";

        if ($hasil->isEmpty()) {
            // Ambil penyakit yang skornya kecil tapi memiliki gejala yang dicentang user
            $penyakitTerkait = $hasilSorted->filter(function($i) {
                return $i['terkait'] == true;
            });

            // Ambil penyakit dengan nilai prior tertinggi untuk dijadikan acuan saran gejala
            $pTertinggi = Penyakit::orderBy('nilai_prior', 'desc')->first();
            $gejalaDisarankan = BasisPengetahuan::where('penyakit_id', $pTertinggi->id)
                                ->whereNotIn('gejala_id', $gejalaUser)
                                ->with('gejala')
                                ->get();
                                
            $pesan = "Tingkat keyakinan diagnosa sangat rendah (di bawah 5%). Namun, berdasarkan gejala yang dipilih, berikut urutan kemungkinan penyakitnya:";
        } else {
            $tertinggi = $hasil->first();
            $pesan = "Berdasarkan gejala yang dipilih, sistem mengarah pada: " . $tertinggi['nama'];
        }

        return view('hasil', compact('hasil', 'pesan', 'gejalaDisarankan', 'penyakitTerkait'));
    }

    public function reset()
    {
        session()->forget('gejala_terpilih');
        return redirect('/diagnosa');
    }
}