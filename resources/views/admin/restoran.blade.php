@extends('admin.layouts.app')
@section('content')
<div class="content-body">
			<div class="container-fluid">
				<div class="row">
					<div class="col-xl-12">
						<div class="card">
							<div class="card-header border-0 pb-0">
								<h4 class="text-black fs-20 mb-0">Data Restoran</h4>
							</div>
							<div class="card-body">
								<a href="{{ route('admin.restoran.create') }}" class="btn btn-primary mb-3">Tambah Restoran</a>
								<div class="table-responsive">
									<table class="table table-responsive-md">
										<thead>
											<tr>
												<th><strong>No</strong></th>
												<th><strong>Nama Restoran</strong></th>
												<th><strong>Pemilik</strong></th>
												<th><strong>Alamat</strong></th>
												<th><strong>Jumlah Menu</strong></th>
												<th><strong>Rating</strong></th>
											</tr>
										</thead>
										<tbody>
											@forelse ($tokos as $toko)
											<tr>
												<td>{{ ($tokos->currentPage() - 1) * $tokos->perPage() + $loop->iteration }}</td>
												<td>{{ $toko->nama }}</td>
												<td>{{ $toko->user->name ?? '-' }}</td>
												<td>{{ $toko->alamat }}</td>
												<td>{{ $toko->menus_count }}</td>
												<td>{{ number_format($toko->rating, 1, ',', '.') }}</td>
											</tr>
											@empty
											<tr>
												<td colspan="6" class="text-center">Belum ada data restoran.</td>
											</tr>
											@endforelse
										</tbody>
									</table>
								</div>
								{{ $tokos->links('pagination::bootstrap-5') }}
							</div>
						</div>
					</div>
				</div>
            </div>
</div>
@endsection
