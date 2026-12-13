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
								<h4 class="text-black fs-20 mb-0">Data Pelanggan</h4>
							</div>
							<div class="card-body">
								<a href="{{ route('admin.pelanggan.create') }}" class="btn btn-primary mb-3">Tambah Pelanggan</a>
								<div class="table-responsive">
									<table class="table table-responsive-md">
										<thead>
											<tr>
												<th><strong>No</strong></th>
												<th><strong>Nama</strong></th>
												<th><strong>Email</strong></th>
												<th><strong>No HP</strong></th>
												<th><strong>Alamat</strong></th>
												<th><strong>Status</strong></th>
												<th><strong>Aksi</strong></th>
											</tr>
										</thead>
										<tbody>
											@forelse ($pelanggans as $pelanggan)
											<tr>
												<td>{{ ($pelanggans->currentPage() - 1) * $pelanggans->perPage() + $loop->iteration }}</td>
												<td>{{ $pelanggan->name }}</td>
												<td>{{ $pelanggan->email }}</td>
												<td>{{ $pelanggan->no_hp ?? '-' }}</td>
												<td>{{ $pelanggan->alamat ?? '-' }}</td>
												<td>{{ $pelanggan->is_active ? 'Aktif' : 'Nonaktif' }}</td>
												<td>
													<a href="{{ route('admin.pelanggan.edit', $pelanggan->id) }}" class="btn btn-primary btn-sm">Edit</a>
													<form method="POST" action="{{ route('admin.pelanggan.status', $pelanggan->id) }}" class="d-inline" onsubmit="return confirm('Ubah status pelanggan ini?')">
														@csrf
														@method('PATCH')
														<button type="submit" class="btn btn-{{ $pelanggan->is_active ? 'danger' : 'primary' }} btn-sm">{{ $pelanggan->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
													</form>
												</td>
											</tr>
											@empty
											<tr>
												<td colspan="7" class="text-center">Belum ada data pelanggan.</td>
											</tr>
											@endforelse
										</tbody>
									</table>
								</div>
								{{ $pelanggans->links('pagination::bootstrap-5') }}
							</div>
						</div>
					</div>
				</div>
            </div>
</div>
@endsection
