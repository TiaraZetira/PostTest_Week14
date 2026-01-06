<!DOCTYPE html>
<html lang="id">
<head>
    <title>LabLoan Simple</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4" style="max-width: 800px;">
    <h3 class="mb-4 text-center">LabLoan System</h3>

    @if(session('success')) <div class="alert alert-success p-2 small">{{ session('success') }}</div> @endif

    <div class="row g-4">
        <div class="col-md-6">
            <h5 class="border-bottom pb-2">Inventori</h5>
            <ul class="list-group">
                @foreach($items as $item)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        {{ $item->name }} 
                        <span class="badge bg-secondary rounded-pill ms-2">{{ $item->stock_total }}</span>
                    </div>
                    <form action="{{ route('loan.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="item_id" value="{{ $item->id }}">
                        <button class="btn btn-sm btn-outline-primary" {{ $item->stock_total <= 0 ? 'disabled' : '' }}>Pinjam</button>
                    </form>
                </li>
                @endforeach
            </ul>
        </div>

        <div class="col-md-6">
            <h5 class="border-bottom pb-2">Aktif</h5>
            <ul class="list-group">
                @forelse($loans->where('status', 'borrowed') as $loan)
                <li class="list-group-item d-flex justify-content-between align-items-center bg-light">
                    <small>{{ $loan->item->name }}</small>
                    <form action="{{ route('loan.return', $loan->id) }}" method="POST">
                        @csrf
                        <button class="btn btn-sm btn-success">Kembali</button>
                    </form>
                </li>
                @empty
                <li class="list-group-item text-muted small text-center">Tidak ada pinjaman aktif</li>
                @endforelse
            </ul>
        </div>
    </div>
</body>
</html>