@extends('admin.layouts.app')
@section('content')
<div class="content-body">
			<div class="container-fluid">
				@if (session('success'))
				<div class="alert alert-success">{{ session('success') }}</div>
				@endif
				@if (session('error'))
				<div class="alert alert-danger">{{ session('error') }}</div>
				@endif
				<div class="row">
					<div class="col-xl-12">
						<div class="card">
							<div class="card-header border-0 pb-0">
								<h4 class="text-black fs-20 mb-0">Data Menu</h4>
							</div>
							<div class="card-body">
								<a href="{{ route('admin.menu.create') }}" class="btn btn-primary mb-3">Tambah Menu</a>
								<div class="table-responsive">
									<table class="table table-responsive-md">
										<thead>
											<tr>
												<th><strong>No</strong></th>
												<th><strong>Nama</strong></th>
												<th><strong>Kategori</strong></th>
												<th><strong>Toko</strong></th>
												<th><strong>Harga</strong></th>
												<th><strong>Tersedia</strong></th>
												<th><strong>Aksi</strong></th>
											</tr>
										</thead>
										<tbody>
											@forelse ($menus as $menu)
											<tr>
												<td>{{ ($menus->currentPage() - 1) * $menus->perPage() + $loop->iteration }}</td>
												<td>{{ $menu->nama }}</td>
												<td>{{ $menu->kategori->nama ?? '-' }}</td>
												<td>{{ $menu->toko->nama ?? '-' }}</td>
												<td>Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>
												<td>{{ $menu->tersedia ? 'Ya' : 'Tidak' }}</td>
												<td>
													<a href="{{ route('admin.menu.edit', $menu->id) }}" class="btn btn-primary btn-sm">Edit</a>
													<form method="POST" action="{{ route('admin.menu.destroy', $menu->id) }}" class="d-inline" onsubmit="return confirm('Hapus menu ini?')">
														@csrf
														@method('DELETE')
														<button type="submit" class="btn btn-danger btn-sm">Hapus</button>
													</form>
												</td>
											</tr>
											@empty
											<tr>
												<td colspan="7" class="text-center">Belum ada data menu.</td>
											</tr>
											@endforelse
										</tbody>
									</table>
								</div>
								{{ $menus->links('pagination::bootstrap-5') }}
							</div>
						</div>
					</div>
				</div>
            </div>
</div>
@endsection
