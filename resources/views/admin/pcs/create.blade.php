
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah PC - Warnet Kita</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark px-4">
        <span class="navbar-brand">WARNET KITA | ADMIN</span>
        <a href="{{ route('admin.pcs.index') }}" class="btn btn-secondary btn-sm">
            Kembali
        </a>
    </nav>

    <div class="container py-4">

        <div class="card shadow-sm">
            <div class="card-body">

                <h3 class="mb-4">Tambah PC Baru</h3>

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
                        <label class="form-label">Nomor PC</label>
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
                        <label class="form-label">Nama PC</label>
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
                        <label class="form-label">Status PC</label>
                        <select name="status" class="form-select" required>
                            <option value="available">Tersedia</option>
                            <option value="maintenance">Maintenance</option>
                            <option value="inactive">Tidak Aktif</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea
                            name="description"
                            class="form-control"
                            rows="3"
                            placeholder="Keterangan komputer (opsional)"
                        >{{ old('description') }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Simpan PC
                    </button>

                    <a href="{{ route('admin.pcs.index') }}" class="btn btn-secondary">
                        Batal
                    </a>

                </form>

            </div>
        </div>

    </div>

</body>
</html>
