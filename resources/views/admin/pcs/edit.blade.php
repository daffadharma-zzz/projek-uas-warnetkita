<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit PC - Warnet Kita</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
        }

        .navbar {
            background: linear-gradient(135deg, #0f172a, #1e3a8a);
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .card-body {
            padding: 30px;
        }

        .btn-primary {
            background: #2563eb;
            border-color: #2563eb;
        }

        .btn-primary:hover {
            background: #1d4ed8;
            border-color: #1d4ed8;
        }

        .form-control,
        .form-select {
            border-radius: 8px;
            padding: 10px 12px;
        }

        @media (max-width: 576px) {
            .card-body {
                padding: 20px;
            }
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

    <div class="container py-4">

        <div class="card">
            <div class="card-body">

                <h3 class="fw-bold mb-4">Edit Data PC</h3>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.pcs.update', $pc->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nomor PC</label>
                        <input
                            type="text"
                            name="pc_number"
                            class="form-control"
                            value="{{ old('pc_number', $pc->pc_number) }}"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama PC</label>
                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            value="{{ old('name', $pc->name) }}"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Status PC</label>
                        <select name="status" class="form-select" required>
                            <option value="available" {{ old('status', $pc->status) == 'available' ? 'selected' : '' }}>
                                Tersedia
                            </option>

                            <option value="in_use" {{ old('status', $pc->status) == 'in_use' ? 'selected' : '' }}>
                                Digunakan
                            </option>

                            <option value="maintenance" {{ old('status', $pc->status) == 'maintenance' ? 'selected' : '' }}>
                                Maintenance
                            </option>

                            <option value="inactive" {{ old('status', $pc->status) == 'inactive' ? 'selected' : '' }}>
                                Tidak Aktif
                            </option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Deskripsi</label>
                        <textarea
                            name="description"
                            class="form-control"
                            rows="3"
                        >{{ old('description', $pc->description) }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary px-4">
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('admin.pcs.index') }}" class="btn btn-secondary px-4">
                        Batal
                    </a>

                </form>

            </div>
        </div>

    </div>

</body>
</html>
