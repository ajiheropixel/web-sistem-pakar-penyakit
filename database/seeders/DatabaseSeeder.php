<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Penyakit;
use App\Models\Gejala;
use App\Models\BasisPengetahuan;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // 1. DATA PENYAKIT (Skala Besar)
        $penyakit = [
            ['Eksim (Dermatitis Atopik)', 0.40], ['Jerawat (Acne Vulgaris)', 0.60], 
            ['Kudis (Scabies)', 0.35], ['Kurap (Tinea Corporis)', 0.30], 
            ['Cacar Air (Varicella)', 0.25], ['Herpes Zoster (Cacar Ular)', 0.15], 
            ['Panu (Pityriasis Versicolor)', 0.45], ['Psoriasis', 0.20],
            ['Urtikaria (Biduran)', 0.35], ['Dermatitis Kontak', 0.40],
            ['Vitiligo', 0.10], ['Melasma', 0.25]
        ];

        $p_ids = [];
        foreach ($penyakit as $p) {
            $created = Penyakit::create(['nama_penyakit' => $p[0], 'nilai_prior' => $p[1]]);
            $p_ids[$p[0]] = $created->id; 
        }

        // 2. DATA GEJALA (Diperluas)
        $gejala = [
            'Gatal', 'Ruam kemerahan', 'Bintik bernanah', 'Bintik berisi air', 
            'Bersisik atau mengelupas', 'Kulit kering', 'Demam ringan', 
            'Rasa nyeri atau perih', 'Gatal memburuk di malam hari', 
            'Bercak putih pada kulit', 'Bercak kemerahan berbentuk melingkar', 
            'Kulit menebal', 'Bercak tebal bersisik keperakan', 'Bentol merah bengkak',
            'Gatal setelah kontak dengan zat tertentu', 'Hilangnya pigmen kulit (bercak pucat)',
            'Bercak coklat/abu-abu di wajah'
        ];

        $g_ids = [];
        foreach ($gejala as $g) {
            $created = Gejala::create(['nama_gejala' => $g]);
            $g_ids[$g] = $created->id;
        }

        // 3. BASIS PENGETAHUAN P(E|H)
        $basis_pengetahuan = [
            ['Eksim (Dermatitis Atopik)', 'Gatal', 0.90],
            ['Eksim (Dermatitis Atopik)', 'Kulit kering', 0.85],
            ['Eksim (Dermatitis Atopik)', 'Kulit menebal', 0.70],
            ['Jerawat (Acne Vulgaris)', 'Bintik bernanah', 0.95],
            ['Jerawat (Acne Vulgaris)', 'Ruam kemerahan', 0.80],
            ['Kudis (Scabies)', 'Gatal memburuk di malam hari', 0.95],
            ['Kudis (Scabies)', 'Bintik berisi air', 0.60],
            ['Kurap (Tinea Corporis)', 'Bercak kemerahan berbentuk melingkar', 0.95],
            ['Kurap (Tinea Corporis)', 'Bersisik atau mengelupas', 0.80],
            ['Psoriasis', 'Bercak tebal bersisik keperakan', 0.95],
            ['Urtikaria (Biduran)', 'Bentol merah bengkak', 0.95],
            ['Dermatitis Kontak', 'Gatal setelah kontak dengan zat tertentu', 0.90],
            ['Vitiligo', 'Hilangnya pigmen kulit (bercak pucat)', 0.95],
            ['Melasma', 'Bercak coklat/abu-abu di wajah', 0.90],
        ];

        $insertData = [];
        foreach ($basis_pengetahuan as $bp) {
            $insertData[] = [
                'penyakit_id' => $p_ids[$bp[0]],
                'gejala_id'   => $g_ids[$bp[1]],
                'nilai_bobot' => $bp[2],
                'created_at'  => now(),
                'updated_at'  => now(),
            ];
        }
        BasisPengetahuan::insert($insertData);
    }
}