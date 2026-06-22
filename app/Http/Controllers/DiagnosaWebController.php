<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DiagnosaWebController extends Controller
{
    // Menampilkan halaman utama dan daftar gejala
    public function index()
    {
        $gejala = DB::table('gejala')->get();
        return view('diagnosa', compact('gejala'));
    }

    // Memproses perhitungan dari form web
    public function hitung(Request $request)
    {
        $gejala_input = $request->input('gejala_id');

        if (!$gejala_input || count($gejala_input) == 0) {
            return redirect()->back()->with('error', 'Silakan pilih minimal satu gejala keluhan.');
        }

        $penyakit = DB::table('penyakit')->get();
        $prob_awal = 1 / $penyakit->count(); 
        $hasil_diagnosa = [];
        $total_bayes = 0;

        // Logika Teorema Bayes
        foreach ($penyakit as $p) {
            $nilai_sementara = $prob_awal;
            foreach ($gejala_input as $g_id) {
                $rule = DB::table('basis_pengetahuan')
                    ->where('penyakit_id', $p->id)
                    ->where('gejala_id', $g_id)
                    ->first();
                $prob_gejala = $rule ? $rule->probabilitas : 0.1;
                $nilai_sementara = $nilai_sementara * $prob_gejala;
            }

            $hasil_diagnosa[] = [
                'nama_penyakit' => $p->nama_penyakit,
                'solusi' => $p->solusi,
                'nilai_bayes' => $nilai_sementara
            ];
            $total_bayes += $nilai_sementara;
        }

        // Normalisasi Persentase
        foreach ($hasil_diagnosa as $key => $hasil) {
            $persentase = ($total_bayes > 0) ? ($hasil['nilai_bayes'] / $total_bayes) * 100 : 0;
            $hasil_diagnosa[$key]['persentase'] = round($persentase, 2);
        }

        // Urutkan dari tertinggi
        usort($hasil_diagnosa, function($a, $b) {
            return $b['persentase'] <=> $a['persentase'];
        });

        $gejala = DB::table('gejala')->get();
        
        return view('diagnosa', [
            'gejala' => $gejala,
            'hasil_tertinggi' => $hasil_diagnosa[0],
            'gejala_terpilih' => $gejala_input
        ]);
    }
}