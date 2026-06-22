<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DiagnosaController extends Controller
{
    public function hitungBayes(Request $request)
    {
        // 1. Tangkap input gejala dari pengguna (berupa array ID gejala)
        // Contoh yang dikirim: [1, 2] (artinya pengguna memilih gejala G01 dan G02)
        $gejala_input = $request->input('gejala_id');

        if (!$gejala_input || count($gejala_input) == 0) {
            return response()->json(['message' => 'Gejala tidak boleh kosong'], 400);
        }

        // 2. Ambil semua data penyakit
        $penyakit = DB::table('penyakit')->get();
        $total_penyakit = $penyakit->count();
        
        // Asumsi probabilitas awal (Prior) semua penyakit adalah sama = 1 / jumlah penyakit
        $prob_awal = 1 / $total_penyakit; 

        $hasil_diagnosa = [];
        $total_bayes = 0;

        // 3. Proses Perhitungan Naive Bayes
        foreach ($penyakit as $p) {
            $nilai_sementara = $prob_awal;

            foreach ($gejala_input as $g_id) {
                // Cari nilai probabilitas gejala terhadap penyakit di basis pengetahuan
                $rule = DB::table('basis_pengetahuan')
                    ->where('penyakit_id', $p->id)
                    ->where('gejala_id', $g_id)
                    ->first();

                // Jika pakar menetapkan relasi, ambil probabilitasnya. Jika tidak, beri nilai kecil (0.1) agar hasil perkalian tidak 0 mutlak
                $prob_gejala = $rule ? $rule->probabilitas : 0.1;
                
                // Kalikan nilai sementara dengan probabilitas gejala (P(E|H))
                $nilai_sementara = $nilai_sementara * $prob_gejala;
            }

            // Simpan hasil hitungan kotor untuk penyakit ini
            $hasil_diagnosa[] = [
                'id' => $p->id,
                'nama_penyakit' => $p->nama_penyakit,
                'solusi' => $p->solusi,
                'nilai_bayes' => $nilai_sementara
            ];
            
            // Tambahkan ke total keseluruhan nilai untuk proses persentase nanti
            $total_bayes += $nilai_sementara;
        }

        // 4. Normalisasi menjadi Persentase Akhir
        foreach ($hasil_diagnosa as $key => $hasil) {
            $persentase = ($total_bayes > 0) ? ($hasil['nilai_bayes'] / $total_bayes) * 100 : 0;
            $hasil_diagnosa[$key]['persentase'] = round($persentase, 2);
        }

        // 5. Urutkan hasil dari persentase terbesar ke terkecil
        usort($hasil_diagnosa, function($a, $b) {
            return $b['persentase'] <=> $a['persentase'];
        });

        // 6. Kembalikan respons dalam format JSON untuk dipakai oleh aplikasi Flutter/Frontend
        return response()->json([
            'status' => 'success',
            'diagnosa_tertinggi' => $hasil_diagnosa[0],
            'detail_semua_penyakit' => $hasil_diagnosa
        ]);
    }
}