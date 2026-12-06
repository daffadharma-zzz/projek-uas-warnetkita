
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen PC - Warnet Kita</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark px-4">
        <span class="navbar-brand">WARNET KITA | ADMIN</span>

        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary btn-sm">
            Kembali ke Dashboard
        </a>
    </nav>

    <div class="container py-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3>Manajemen PC</h3>
                <p class="text-muted mb-0">
                    Daftar komputer yang terdaftar di sistem.
                </p>
            </div>

            <a href="{{ route('admin.pcs.create') }}" class="btn btn-primary">
                + Tambah PC
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <div class="card shadow-sm">
            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">

                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Nomor PC</th>
                                <th>Nama PC</th>
                                <th>Status</th>
                                <th>Deskripsi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($pcs as $index => $pc)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $pc->pc_number }}</td>
                                    <td>{{ $pc->name }}</td>

                                    <td>
                                        @if ($pc->status === 'available')
                                            <span class="badge bg-success">Tersedia</span>
                                        @elseif ($pc->status === 'in_use')
                                            <span class="badge bg-warning text-dark">Digunakan</span>
                                        @elseif ($pc->status === 'maintenance')
                                            <span class="badge bg-danger">Maintenance</span>
                                        @else
                                            <span class="badge bg-secondary">Tidak Aktif</span>
                                        @endif
                                    </td>

                                    <td>{{ $pc->description ?? '-' }}</td>

                                    <td>
                                        <a href="{{ route('admin.pcs.edit', $pc->id) }}"
                                           class="btn btn-warning btn-sm">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.pcs.destroy', $pc->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus PC ini?')"
                                              style="display: inline;">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-danger btn-sm">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">
                                        Belum ada PC terdaftar.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

                <p class="text-muted mb-0">
                    Total PC: {{ $pcs->count() }}
                </p>

            </div>
        </div>

    </div>

</body>
</html>