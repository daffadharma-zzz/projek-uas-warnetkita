
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit PC - Warnet Kita</title>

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

                <h3 class="mb-4">Edit Data PC</h3>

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
                        <label class="form-label">Nomor PC</label>
                        <input
                            type="text"
                            name="pc_number"
                            class="form-control"
                            value="{{ old('pc_number', $pc->pc_number) }}"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama PC</label>
                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            value="{{ old('name', $pc->name) }}"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status PC</label>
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

                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea
                            name="description"
                            class="form-control"
                            rows="3"
                        >{{ old('description', $pc->description) }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Simpan Perubahan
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
