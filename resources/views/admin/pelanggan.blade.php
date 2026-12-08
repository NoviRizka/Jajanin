@extends('admin.layouts.app')
@section('content')
<div class="content-body">
			<div class="container-fluid">
				<div class="row">
					<div class="col-xl-12">
						<div class="card">
							<div class="card-header border-0 pb-0">
								<h4 class="text-black fs-20 mb-0">Data Pelanggan</h4>
							</div>
							<div class="card-body">
								<div class="table-responsive">
									<table class="table table-responsive-md">
										<thead>
											<tr>
												<th><strong>No</strong></th>
												<th><strong>Nama</strong></th>
												<th><strong>Email</strong></th>
												<th><strong>No HP</strong></th>
												<th><strong>Alamat</strong></th>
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
											</tr>
											@empty
											<tr>
												<td colspan="5" class="text-center">Belum ada data pelanggan.</td>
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
