<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen PC - Warnet Kita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f1f5f9;
            font-family: Arial, sans-serif;
            min-height: 100vh;
        }

        .navbar {
            background: linear-gradient(135deg, #0f172a, #1e3a8a);
        }

        .page-title {
            color: #0f172a;
            font-weight: bold;
        }

        .content-card {
            background: white;
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 18px rgba(0, 0, 0, 0.07);
        }

        .table {
            margin-bottom: 0;
        }

        .table thead th {
            background: #1e3a8a;
            color: white;
            font-weight: bold;
            white-space: nowrap;
            padding: 13px;
        }

        .table tbody td {
            padding: 12px;
            vertical-align: middle;
        }

        .badge {
            padding: 7px 11px;
            border-radius: 20px;
            font-weight: 500;
        }

        .btn-primary {
            background: #2563eb;
            border: none;
            border-radius: 8px;
            padding: 10px 16px;
            font-weight: bold;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        .btn-warning,
        .btn-danger {
            border-radius: 7px;
        }

        .alert {
            border-radius: 10px;
        }

        @media (max-width: 576px) {
            .container {
                padding-left: 15px;
                padding-right: 15px;
            }

            .page-header {
                align-items: flex-start !important;
                gap: 15px;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-dark px-4 py-3">
        <span class="navbar-brand fw-bold">
            WARNET KITA | ADMIN
        </span>

        <a href="{{ route('admin.dashboard') }}"
           class="btn btn-outline-light btn-sm">
            Kembali ke Dashboard
        </a>
    </nav>

    <div class="container py-4">

        <div class="d-flex justify-content-between align-items-center mb-4 page-header">
            <div>
                <h3 class="page-title">Manajemen PC</h3>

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

        <div class="card content-card">
            <div class="card-body p-4">

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">

                        <thead>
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

                                    <td class="fw-semibold">
                                        {{ $pc->name }}
                                    </td>

                                    <td>
                                        @if ($pc->status === 'available')
                                            <span class="badge bg-success">
                                                Tersedia
                                            </span>
                                        @elseif ($pc->status === 'in_use')
                                            <span class="badge bg-warning text-dark">
                                                Digunakan
                                            </span>
                                        @elseif ($pc->status === 'maintenance')
                                            <span class="badge bg-danger">
                                                Maintenance
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                Tidak Aktif
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        {{ $pc->description ?? '-' }}
                                    </td>

                                    <td>
                                        <div class="d-flex gap-1">
                                            <a href="{{ route('admin.pcs.edit', $pc->id) }}"
                                               class="btn btn-warning btn-sm">
                                                Edit
                                            </a>

                                            <form action="{{ route('admin.pcs.destroy', $pc->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus PC ini?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        Belum ada PC terdaftar.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

                <p class="text-muted mb-0 mt-3">
                    Total PC: {{ $pcs->count() }}
                </p>

            </div>
        </div>

    </div>

</body>
</html>
