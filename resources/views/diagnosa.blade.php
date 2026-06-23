<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pakar Kulit Naive Bayes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .gejala-box {
            max-height: 400px;
            overflow-y: auto;
            border: 1px solid #dee2e6;
            padding: 15px;
            border-radius: 8px;
            background-color: #f8f9fa;
        }

        .gejala-item {
            background: white;
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #e9ecef;
            transition: all 0.2s;
        }

        .gejala-item:hover {
            border-color: #0d6efd;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }
    </style>
</head>

<body class="bg-light">

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow border-0 rounded-3">
                    <div class="card-header bg-primary text-white p-4 text-center">
                        <h3 class="mb-0 fw-bold">Sistem Pakar Diagnosa Penyakit Kulit</h3>
                        <p class="mb-0 mt-1">Pilih gejala yang sedang Anda alami</p>
                    </div>

                    <div class="card-body p-4">
                        @if ($errors->any())
                            <div class="alert alert-danger shadow-sm">{{ $errors->first() }}</div>
                        @endif

                        <form action="{{ route('diagnosa.hitung') }}" method="POST">
                            @csrf

                            <div class="mb-4">
                                <input type="text" id="searchGejala" class="form-control form-control-lg shadow-sm"
                                    placeholder="🔍 Cari gejala di sini... (misal: gatal, merah, ruam)">
                            </div>

                            <div class="gejala-box mb-4 shadow-inner">
                                <div class="row g-3" id="gejalaList">
                                    @foreach ($gejalas as $gejala)
                                        <div class="col-md-6 col-lg-4 gejala-card">
                                            <div class="gejala-item h-100">
                                                <div class="form-check custom-checkbox">
                                                    <input class="form-check-input" type="checkbox" name="gejala_ids[]"value="{{ $gejala->id }}" id="g{{ $gejala->id }}"
                                                        {{ in_array($gejala->id, $gejalaTerpilih) ? 'checked' : '' }}>
                                                    <label class="form-check-label w-100 ms-1" style="cursor: pointer;"
                                                        for="g{{ $gejala->id }}">
                                                        {{ $gejala->nama_gejala }}
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold shadow-sm">
                                🔬 Proses Diagnosa
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('searchGejala').addEventListener('input', function() {
            let filter = this.value.toLowerCase();
            let items = document.querySelectorAll('.gejala-card');

            items.forEach(function(item) {
                let label = item.querySelector('label').textContent.toLowerCase();
                item.style.display = label.includes(filter) ? '' : 'none';
            });
        });
    </script>

</body>

</html>
