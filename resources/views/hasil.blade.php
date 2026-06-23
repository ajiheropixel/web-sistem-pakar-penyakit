<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Diagnosa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow border-0 rounded-3">
                <div class="card-header bg-success text-white p-4 text-center">
                    <h3 class="mb-0 fw-bold">Laporan Hasil Diagnosa</h3>
                </div>
                
                <div class="card-body p-4">
                    
                    <div class="alert alert-info border-0 shadow-sm fs-5 text-center mb-4">
                        {{ $pesan }}
                    </div>

                    @if($hasil->isNotEmpty())
                        <div class="table-responsive shadow-sm rounded">
                            <table class="table table-hover table-bordered mb-0 text-center">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Kemungkinan Penyakit</th>
                                        <th>Tingkat Keyakinan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($hasil as $item)
                                    <tr>
                                        <td class="fw-bold text-primary">{{ $item['nama'] }}</td>
                                        <td>
                                            <span class="badge bg-success fs-6">
                                                {{ number_format($item['skor'] * 100, 2) }}%
                                            </span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif

                    @if(isset($penyakitTerkait) && count($penyakitTerkait) > 0)
                        <div class="alert alert-warning shadow-sm mt-4">
                            <h5 class="fw-bold text-dark mb-3">🩺 Kemungkinan Penyakit Terkait:</h5>
                            <div class="row">
                                @foreach($penyakitTerkait as $pt)
                                    <div class="col-md-6 mb-2">
                                        <div class="p-2 border rounded bg-white border-warning d-flex justify-content-between align-items-center shadow-sm">
                                            <span class="fw-bold text-secondary">🔸 {{ $pt['nama'] }}</span>
                                            <span class="badge bg-warning text-dark fs-6 border border-warning">
                                                {{ number_format($pt['skor'] * 100, 2) }}%
                                            </span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if(isset($gejalaDisarankan) && count($gejalaDisarankan) > 0)
                        <div class="mt-4">
                            <h5 class="fw-bold text-danger">Pertanyaan Tambahan:</h5>
                            <ul class="list-group shadow-sm">
                                @foreach($gejalaDisarankan as $item)
                                    <li class="list-group-item">
                                        Apakah Anda juga mengalami: <strong>{{ $item->gejala->nama_gejala }}</strong>?
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="text-center mt-5 d-flex justify-content-center gap-3">
                        <a href="/diagnosa" class="btn btn-primary btn-lg shadow-sm">
                            ✏️ Edit Gejala Sebelumnya
                        </a>
                        <a href="{{ route('diagnosa.reset') }}" class="btn btn-outline-danger btn-lg shadow-sm">
                            🔄 Mulai Diagnosa Baru
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>