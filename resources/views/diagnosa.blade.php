<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Klinik Kulit | Sistem Pakar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f7f6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .navbar-medical {
            background-color: #0056D2;
        }

        .card-medical {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .btn-diagnosa {
            background-color: #0056D2;
            color: white;
            font-weight: bold;
            padding: 12px;
            border-radius: 8px;
        }

        .btn-diagnosa:hover {
            background-color: #0043a8;
            color: white;
        }

        .result-box {
            background-color: #e9f2ff;
            border-left: 5px solid #0056D2;
            padding: 20px;
            border-radius: 8px;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-dark navbar-medical shadow-sm">
        <div class="container py-2">
            <span class="navbar-brand mb-0 h1">⚕️ Sistem Pakar Diagnosa Kulit</span>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row">

            <div class="col-md-6 mb-4">
                <div class="card card-medical">
                    <div class="card-body p-4">
                        <h5 class="card-title text-primary fw-bold mb-1">Pemeriksaan Gejala</h5>
                        <p class="text-muted small mb-4">Silakan centang keluhan yang sedang Anda rasakan pada kulit
                            Anda saat ini.</p>

                        @if (session('error'))
                            <div class="alert alert-danger small">{{ session('error') }}</div>
                        @endif

                        <form action="{{ route('diagnosa.hitung') }}" method="POST">
                            @csrf
                            <div class="list-group mb-4">
                                @foreach ($gejala as $g)
                                    <label class="list-group-item d-flex gap-3 align-items-center">
                                        <input class="form-check-input flex-shrink-0" type="checkbox" name="gejala_id[]"
                                            value="{{ $g->id }}"
                                            @if (isset($gejala_terpilih) && in_array($g->id, $gejala_terpilih)) checked @endif>
                                        <span class="pt-1 form-checked-content">
                                            <strong>{{ $g->kode_gejala }}</strong> - {{ $g->nama_gejala }}
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                            <button type="submit" class="btn btn-diagnosa w-100">Analisa Penyakit</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                @if (isset($hasil_tertinggi))
                    <div class="card card-medical border-0">
                        <div class="card-body p-4">
                            <h5 class="card-title text-success fw-bold mb-4">🩺 Hasil Analisis Medis</h5>

                            <div class="result-box mb-4">
                                <h6 class="text-muted mb-1">Diagnosis Penyakit:</h6>
                                <h2 class="text-primary fw-bold">{{ $hasil_tertinggi['nama_penyakit'] }}</h2>
                                <h5 class="text-danger mt-2">Tingkat Keyakinan: {{ $hasil_tertinggi['persentase'] }}%
                                </h5>
                            </div>

                            <h6 class="fw-bold">Saran Penanganan:</h6>
                            <p class="text-secondary bg-light p-3 rounded border">
                                {{ $hasil_tertinggi['solusi'] }}
                            </p>

                            <a href="{{ url('/') }}" class="btn btn-outline-secondary w-100 mt-3">Reset
                                Pemeriksaan</a>
                        </div>
                    </div>
                @else
                    <div
                        class="card card-medical h-100 d-flex align-items-center justify-content-center text-center p-5 text-muted">
                        <div>
                            <h1 class="display-4 mb-3">📋</h1>
                            <h5>Menunggu Input Pasien</h5>
                            <p class="small">Pilih gejala di samping dan tekan tombol analisa untuk melihat hasil
                                perhitungan Teorema Bayes.</p>
                        </div>
                    </div>
                @endif
            </div>

        </div>
    </div>

</body>

</html>
