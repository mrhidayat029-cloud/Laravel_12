<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Data Products - SantriKoding.com</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
    .table tbody tr {
        transition: 0.2s;
    }

    .table tbody tr:hover {
        transform: scale(1.01);
        background: #f8fafc;
    }
    </style>

</head>
<body style="background:#f8fafc">
    
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('products.index') }}">
            📦 Sistem Manajemen Produk
        </a>

        <div class="ms-auto">
            <a href="{{ route('products.index') }}" class="btn btn-outline-light btn-sm">
                Dashboard
            </a>

            <a href="{{ route('products.create') }}" class="btn btn-success rounded-pill px-4 mb-3">
                <i class="bi bi-plus-circle"></i> Tambah Produk
            </a>
        </div>
    </div>
</nav>

    <div class="container mt-5">
        <div class="row">
            <div class="col-md-12">
                <div>
                    <div class="text-center py-5">
                        <h1 class="fw-bold display-5">
                            Sistem Manajemen Produk
                        </h1>

                        <p class="text-muted fs-5">
                            Kelola data produk dengan mudah dan efisien
                        </p>

                        <a href="https://github.com/mrhidayat029-cloud"
                        target="_blank"
                        class="btn btn-dark rounded-pill">
                        <i class="bi bi-github"></i>
                        Github Project
                        </a>

                        <div class="row mb-4">

                            <!-- Total Produk -->
                            <div class="col-md-3">
                                <div class="card border-0 shadow-sm h-100">
                                    <div class="card-body">
                                        <h6 class="text-muted">📦 Total Produk</h6>
                                        <h2 class="fw-bold">{{ $totalProducts }}</h2>
                                    </div>
                                </div>
                            </div>

                            <!-- Total Stock -->
                            <div class="col-md-3">
                                <div class="card border-0 shadow-sm h-100">
                                    <div class="card-body">
                                        <h6 class="text-muted">📚 Total Stock</h6>
                                        <h2 class="fw-bold">{{ $totalStock }}</h2>
                                    </div>
                                </div>
                            </div>

                            <!-- Produk Terbaru -->
                            <div class="col-md-3">
                                <div class="card border-0 shadow-sm h-100">
                                    <div class="card-body">
                                        <h6 class="text-muted">🆕 Produk Terbaru</h6>

                                        @if($latestProduct)
                                            <small>{{ $latestProduct->title }}</small>
                                        @else
                                            <small>Belum ada data</small>
                                        @endif

                                    </div>
                                </div>
                            </div>

                            <!-- Produk Termahal -->
                            <div class="col-md-3">
                                <div class="card border-0 shadow-sm h-100">
                                    <div class="card-body">
                                        <h6 class="text-muted">💰 Produk Termahal</h6>

                                        @if($mostExpensiveProduct)
                                            <small>{{ $mostExpensiveProduct->title }}</small>
                                            <br>
                                            <strong>
                                                Rp {{ number_format($mostExpensiveProduct->price,0,',','.') }}
                                            </strong>
                                        @else
                                            <small>Belum ada data</small>
                                        @endif

                                    </div>
                                </div>
                            </div>
                            <!-- Stok Menipis -->
                            <div class="col-md-3 mt-3">
                                <div class="card border-0 shadow-sm h-100">
                                    <div class="card-body">
                                        <h6 class="text-muted">⚠️ Stok Menipis</h6>
                                        <h2 class="fw-bold text-warning">
                                            {{ $lowStock }}
                                        </h2>
                                    </div>
                                </div>
                            </div>

                            <!-- Stok Habis -->
                            <div class="col-md-3 mt-3">
                                <div class="card border-0 shadow-sm h-100">
                                    <div class="card-body">
                                        <h6 class="text-muted">❌ Stok Habis</h6>
                                        <h2 class="fw-bold text-danger">
                                            {{ $outOfStock }}
                                        </h2>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr>
                </div>
                <form action="{{ route('products.index') }}" method="GET">
                    <div class="input-group mb-3">

                        <input type="text"
                            name="search"
                            value="{{ request('search') }}"
                            class="form-control"
                            placeholder="Cari judul produk...">

                        <button class="btn btn-primary" type="submit">
                            <i class="bi bi-search"></i> Cari
                        </button>

                        <a href="{{ route('products.index') }}"
                        class="btn btn-secondary">
                            Reset
                        </a>

                    </div>
                </form>
                <div class="card border-0 shadow-sm rounded">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0 fw-bold">
                                Daftar Produk
                            </h5>

                            <a href="{{ route('products.create') }}"
                            class="btn btn-success rounded-pill px-4">
                                <i class="bi bi-plus-circle"></i>
                                Tambah Produk
                            </a>
                        </div>
                        <table class="table table-hover table-striped align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th>📷 Image</th>
                                    <th>📦 Produk</th>
                                    <th>💰 Harga</th>
                                    <th>📊 Stock</th>
                                    <th width="20%">⚙️ Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                 @forelse ($products as $product)
                                    <tr>
                                        <td class="text-center">
                                            <img
                                            src="{{ asset('/storage/products/'.$product->image) }}"
                                            class="rounded-3 shadow-sm border"
                                            style="width:120px;height:120px;object-fit:cover">
                                        </td>
                                        <td>
                                            <div class="fw-bold">
                                                {{ $product->title }}
                                            </div>
                                        </td>
                                        <td>
                                            <span class="fw-bold text-success">
                                                Rp {{ number_format($product->price,0,',','.') }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($product->stock > 5)
                                                <span class="badge bg-success">{{ $product->stock }}</span>
                                            @elseif($product->stock > 0)
                                                <span class="badge bg-warning text-dark">{{ $product->stock }}</span>
                                            @else
                                                <span class="badge bg-danger">Habis</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <form
                                            action="{{ route('products.destroy', $product->id) }}"
                                            method="POST"
                                            class="delete-form d-flex justify-content-center gap-1">
                                                <a href="{{ route('products.show', $product->id) }}"
                                                    class="btn btn-dark btn-sm rounded-pill">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <a href="{{ route('products.edit', $product->id) }}"
                                                    class="btn btn-primary btn-sm rounded-pill">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="btn btn-danger btn-sm rounded-pill">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5">
                                            <div class="alert alert-warning text-center mb-0">
                                                Belum ada produk yang tersedia
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                        {{ $products->appends(request()->query())->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body">

            <h5 class="fw-bold mb-3">
                📊 Statistik Stock Produk
            </h5>

            <div style="height:300px;">
                <canvas id="stockChart"></canvas>
            </div>

        </div>
    </div>

    <footer class="text-center mt-5 mb-3 text-muted">
        <p>
            © 2026 Sistem Manajemen Produk |
            Developed by Muhammad Rahman Hidayat
        </p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        //message with sweetalert
        @if(session('success'))
            Swal.fire({
                icon: "success",
                title: "BERHASIL",
                text: "{{ session('success') }}",
                showConfirmButton: false,
                timer: 2000
            });
        @elseif(session('error'))
            Swal.fire({
                icon: "error",
                title: "GAGAL!",
                text: "{{ session('error') }}",
                showConfirmButton: false,
                timer: 2000
            });
        @endif

    </script>
    <script>
    const ctx = document.getElementById('stockChart');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: [
                @foreach($chartProducts as $product)
                    "{{ $product->title }}",
                @endforeach
            ],
            datasets: [{
                label: 'Jumlah Stock',
                data: [
                    @foreach($chartProducts as $product)
                        {{ $product->stock }},
                    @endforeach
                ],
                backgroundColor: '#3b82f6',
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    display: false
                }
            },

            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: '#e5e7eb'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
    </script>

    <script>
        @if(session('success'))
            Swal.fire({
                icon: "success",
                title: "BERHASIL",
                text: "{{ session('success') }}",
                showConfirmButton: false,
                timer: 2000
            });
        @endif
    </script>
    <script>
    document.querySelectorAll('.delete-form').forEach(form => {

        form.addEventListener('submit', function(e) {

            e.preventDefault();

            Swal.fire({
                title: 'Yakin ingin menghapus?',
                text: "Data yang dihapus tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {

                if (result.isConfirmed) {
                    form.submit();
                }

            });

        });

    });
    </script>
</body>
</html>
