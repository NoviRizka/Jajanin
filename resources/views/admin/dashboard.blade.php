@extends('admin.layouts.app')
@section('content')
<div class="content-body">
    <div class="container-fluid">
        @if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
        @if (session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif

        <div class="row">
            <div class="col-xl-3 col-sm-6">
                <div class="card"><div class="card-body">
                    <p class="mb-1">Total Menu</p><h3 class="text-black">{{ number_format($totalMenu) }}</h3>
                </div></div>
            </div>
            <div class="col-xl-3 col-sm-6">
                <div class="card"><div class="card-body">
                    <p class="mb-1">Total Pendapatan Selesai</p><h3 class="text-black">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
                </div></div>
            </div>
            <div class="col-xl-3 col-sm-6">
                <div class="card"><div class="card-body">
                    <p class="mb-1">Total Pesanan</p><h3 class="text-black">{{ number_format($totalPesanan) }}</h3>
                </div></div>
            </div>
            <div class="col-xl-3 col-sm-6">
                <div class="card"><div class="card-body">
                    <p class="mb-1">{{ auth()->user()->isAdmin() ? 'Total Pelanggan' : 'Pelanggan Toko' }}</p><h3 class="text-black">{{ number_format($totalPelanggan) }}</h3>
                </div></div>
            </div>
        </div>

        @if (auth()->user()->isAdmin())
        <div class="card">
            <div class="card-header"><h4 class="text-black fs-20 mb-0">Data User Terbaru</h4><a href="{{ route('admin.pelanggan.index') }}" class="btn btn-primary btn-sm">Kelola User</a></div>
            <div class="card-body table-responsive">
                <table class="table table-responsive-md">
                    <thead><tr><th>Nama</th><th>Email</th><th>No HP</th><th>Status</th></tr></thead>
                    <tbody>
                    @forelse ($dashboardUsers as $item)
                        <tr><td>{{ $item->name }}</td><td>{{ $item->email }}</td><td>{{ $item->no_hp ?? '-' }}</td><td>{{ $item->is_active ? 'Aktif' : 'Nonaktif' }}</td></tr>
                    @empty <tr><td colspan="4" class="text-center">Belum ada data user.</td></tr> @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h4 class="text-black fs-20 mb-0">Data Restoran Terbaru</h4><a href="{{ route('admin.restoran.index') }}" class="btn btn-primary btn-sm">Kelola Restoran</a></div>
            <div class="card-body table-responsive">
                <table class="table table-responsive-md">
                    <thead><tr><th>Nama Restoran</th><th>Pemilik</th><th>Alamat</th><th>Jumlah Menu</th><th>Rating</th></tr></thead>
                    <tbody>
                    @forelse ($dashboardTokos as $item)
                        <tr><td>{{ $item->nama }}</td><td>{{ $item->user->name ?? '-' }}</td><td>{{ $item->alamat }}</td><td>{{ $item->menus_count }}</td><td>{{ number_format($item->rating, 1, ',', '.') }}</td></tr>
                    @empty <tr><td colspan="5" class="text-center">Belum ada data restoran.</td></tr> @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        <div class="card">
            <div class="card-header"><h4 class="text-black fs-20 mb-0">Data Menu Terbaru</h4><a href="{{ route('admin.menu.index') }}" class="btn btn-primary btn-sm">Kelola Menu</a></div>
            <div class="card-body table-responsive">
                <table class="table table-responsive-md">
                    <thead><tr><th>Nama Menu</th><th>Kategori</th><th>Restoran</th><th>Harga</th><th>Status</th></tr></thead>
                    <tbody>
                    @forelse ($dashboardMenus as $item)
                        <tr><td>{{ $item->nama }}</td><td>{{ $item->kategori->nama ?? '-' }}</td><td>{{ $item->toko->nama ?? '-' }}</td><td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td><td>{{ $item->tersedia ? 'Tersedia' : 'Tidak tersedia' }}</td></tr>
                    @empty <tr><td colspan="5" class="text-center">Belum ada data menu.</td></tr> @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h4 class="text-black fs-20 mb-0">Data Pesanan Terbaru</h4><a href="{{ route('admin.pesanan.index') }}" class="btn btn-primary btn-sm">Kelola Pesanan</a></div>
            <div class="card-body table-responsive">
                <table class="table table-responsive-md">
                    <thead><tr><th>Kode Pesanan</th><th>Pelanggan</th><th>Restoran</th><th>Total</th><th>Status</th><th>Tanggal</th></tr></thead>
                    <tbody>
                    @forelse ($dashboardPesanans as $item)
                        <tr>
                            <td><a href="{{ route('admin.pesanan.show', $item->id) }}">{{ $item->kode_pesanan }}</a></td><td>{{ $item->user->name ?? '-' }}</td><td>{{ $item->toko->nama ?? '-' }}</td>
                            <td>Rp {{ number_format($item->total, 0, ',', '.') }}</td><td>{{ ucfirst($item->status) }}</td>
                            <td>{{ $item->created_at?->format('d/m/Y H:i') ?? '-' }}</td>
                        </tr>
                    @empty <tr><td colspan="6" class="text-center">Belum ada data pesanan.</td></tr> @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
