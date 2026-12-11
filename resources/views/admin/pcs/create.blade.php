<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah PC - Warnet Kita</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f1f5f9;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: linear-gradient(135deg, #0f172a, #1e3a8a);
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        .card-title {
            color: #1e3a8a;
            font-weight: bold;
        }

        .form-control,
        .form-select {
            border-radius: 8px;
            padding: 10px 12px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 0.2rem rgba(37, 99, 235, 0.15);
        }

        .btn-primary {
            background-color: #2563eb;
            border-color: #2563eb;
            border-radius: 8px;
        }

        .btn-primary:hover {
            background-color: #1d4ed8;
            border-color: #1d4ed8;
        }

        .btn-secondary {
            border-radius: 8px;
        }

        .page-title {
            color: #1e3a8a;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-dark px-4 py-3">
        <span class="navbar-brand fw-bold">WARNET KITA | ADMIN</span>

        <a href="{{ route('admin.pcs.index') }}" class="btn btn-outline-light btn-sm">
            Kembali
        </a>
    </nav>

    <div class="container py-5">

        <div class="row justify-content-center">
            <div class="col-lg-8">

                <div class="card">
                    <div class="card-body p-4">

                        <h3 class="page-title mb-4">Tambah PC Baru</h3>

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('admin.pcs.store') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Nomor PC</label>
                                <input
                                    type="text"
                                    name="pc_number"
                                    class="form-control"
                                    value="{{ old('pc_number') }}"
                                    placeholder="Contoh: PC-06"
                                    required
                                >
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Nama PC</label>
                                <input
                                    type="text"
                                    name="name"
                                    class="form-control"
                                    value="{{ old('name') }}"
                                    placeholder="Contoh: Komputer Gaming 06"
                                    required
                                >
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Status PC</label>
                                <select name="status" class="form-select" required>
                                    <option value="available">Tersedia</option>
                                    <option value="maintenance">Maintenance</option>
                                    <option value="inactive">Tidak Aktif</option>
                                </select>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold">Deskripsi</label>
                                <textarea
                                    name="description"
                                    class="form-control"
                                    rows="3"
                                    placeholder="Keterangan komputer (opsional)"
                                >{{ old('description') }}</textarea>
                            </div>

                            <button type="submit" class="btn btn-primary px-4">
                                Simpan PC
                            </button>

                            <a href="{{ route('admin.pcs.index') }}" class="btn btn-secondary px-4">
                                Batal
                            </a>

                        </form>

                    </div>
                </div>

            </div>
        </div>

    </div>

</body>
</html>
