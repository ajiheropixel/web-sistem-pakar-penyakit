<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PakarSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Data 5 Penyakit Kulit
        DB::table('penyakit')->insert([
            ['id' => 1, 'kode_penyakit' => 'P01', 'nama_penyakit' => 'Panu', 'deskripsi' => 'Infeksi jamur pada kulit', 'solusi' => 'Gunakan salep antijamur (Miconazole).'],
            ['id' => 2, 'kode_penyakit' => 'P02', 'nama_penyakit' => 'Kurap', 'deskripsi' => 'Penyakit kulit akibat jamur (Dermatofita)', 'solusi' => 'Jaga kebersihan kulit dan gunakan salep Ketoconazole.'],
            ['id' => 3, 'kode_penyakit' => 'P03', 'nama_penyakit' => 'Kudis', 'deskripsi' => 'Penyakit kulit akibat tungau (Sarcoptes scabiei)', 'solusi' => 'Gunakan krim Permethrin dan cuci bersih semua pakaian.'],
            ['id' => 4, 'kode_penyakit' => 'P04', 'nama_penyakit' => 'Eksim', 'deskripsi' => 'Peradangan kulit kronis', 'solusi' => 'Gunakan pelembap kulit dan hindari alergen.'],
            ['id' => 5, 'kode_penyakit' => 'P05', 'nama_penyakit' => 'Dermatitis', 'deskripsi' => 'Iritasi kulit akibat kontak dengan zat tertentu', 'solusi' => 'Hindari pemicu iritasi dan gunakan krim kortikosteroid.'],
        ]);

        // 2. Data 5 Gejala Umum
        DB::table('gejala')->insert([
            ['id' => 1, 'kode_gejala' => 'G01', 'nama_gejala' => 'Kulit terasa gatal'],
            ['id' => 2, 'kode_gejala' => 'G02', 'nama_gejala' => 'Timbul bercak merah atau ruam'],
            ['id' => 3, 'kode_gejala' => 'G03', 'nama_gejala' => 'Kulit mengelupas atau bersisik'],
            ['id' => 4, 'kode_gejala' => 'G04', 'nama_gejala' => 'Terasa perih atau panas'],
            ['id' => 5, 'kode_gejala' => 'G05', 'nama_gejala' => 'Timbul bintik berair'],
        ]);

        // 3. Data Basis Pengetahuan (Nilai Probabilitas Pakar P(E|H))
        // Format: penyakit_id, gejala_id, probabilitas (0.0 - 1.0)
        DB::table('basis_pengetahuan')->insert([
            // Rule untuk Panu
            ['penyakit_id' => 1, 'gejala_id' => 1, 'probabilitas' => 0.6],
            ['penyakit_id' => 1, 'gejala_id' => 3, 'probabilitas' => 0.8],
            
            // Rule untuk Kurap
            ['penyakit_id' => 2, 'gejala_id' => 1, 'probabilitas' => 0.9],
            ['penyakit_id' => 2, 'gejala_id' => 2, 'probabilitas' => 0.7],
            ['penyakit_id' => 2, 'gejala_id' => 3, 'probabilitas' => 0.5],

            // Rule untuk Kudis
            ['penyakit_id' => 3, 'gejala_id' => 1, 'probabilitas' => 0.9],
            ['penyakit_id' => 3, 'gejala_id' => 5, 'probabilitas' => 0.8],

            // Rule untuk Eksim
            ['penyakit_id' => 4, 'gejala_id' => 1, 'probabilitas' => 0.8],
            ['penyakit_id' => 4, 'gejala_id' => 2, 'probabilitas' => 0.9],
            ['penyakit_id' => 4, 'gejala_id' => 4, 'probabilitas' => 0.6],

            // Rule untuk Dermatitis
            ['penyakit_id' => 5, 'gejala_id' => 2, 'probabilitas' => 0.8],
            ['penyakit_id' => 5, 'gejala_id' => 4, 'probabilitas' => 0.9],
        ]);
    }
}