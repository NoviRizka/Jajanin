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
								<h4 class="text-black fs-20 mb-0">Data Kategori</h4>
							</div>
							<div class="card-body">
								<a href="{{ route('admin.kategori.create') }}" class="btn btn-primary mb-3">Tambah Kategori</a>
								<div class="table-responsive">
									<table class="table table-responsive-md">
										<thead>
											<tr>
												<th><strong>No</strong></th>
												<th><strong>Nama</strong></th>
												<th><strong>Jumlah Menu</strong></th>
												<th><strong>Aksi</strong></th>
											</tr>
										</thead>
										<tbody>
											@forelse ($kategoris as $kategori)
											<tr>
												<td>{{ ($kategoris->currentPage() - 1) * $kategoris->perPage() + $loop->iteration }}</td>
												<td>{{ $kategori->nama }}</td>
												<td>{{ $kategori->menus_count }}</td>
												<td>
													<a href="{{ route('admin.kategori.edit', $kategori->id) }}" class="btn btn-primary btn-sm">Edit</a>
													<form method="POST" action="{{ route('admin.kategori.destroy', $kategori->id) }}" class="d-inline" onsubmit="return confirm('Hapus kategori ini?')">
														@csrf
														@method('DELETE')
														<button type="submit" class="btn btn-danger btn-sm">Hapus</button>
													</form>
												</td>
											</tr>
											@empty
											<tr>
												<td colspan="4" class="text-center">Belum ada data kategori.</td>
											</tr>
											@endforelse
										</tbody>
									</table>
								</div>
								{{ $kategoris->links('pagination::bootstrap-5') }}
							</div>
						</div>
					</div>
				</div>
            </div>
</div>
@endsection
