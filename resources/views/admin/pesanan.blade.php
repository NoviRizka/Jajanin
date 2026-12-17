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
								<h4 class="text-black fs-20 mb-0">Data Pesanan</h4>
							</div>
							<div class="card-body">
								<div class="table-responsive">
									<table class="table table-responsive-md">
										<thead>
											<tr>
												<th><strong>No</strong></th>
												<th><strong>Kode Pesanan</strong></th>
												<th><strong>Pelanggan</strong></th>
												<th><strong>Toko</strong></th>
												<th><strong>Total</strong></th>
												<th><strong>Status</strong></th>
												<th><strong>Aksi</strong></th>
											</tr>
										</thead>
										<tbody>
											@forelse ($pesanans as $pesanan)
											<tr>
												<td>{{ ($pesanans->currentPage() - 1) * $pesanans->perPage() + $loop->iteration }}</td>
												<td>{{ $pesanan->kode_pesanan }}</td>
												<td>{{ $pesanan->user->name ?? '-' }}</td>
												<td>{{ $pesanan->toko->nama ?? '-' }}</td>
												<td>Rp {{ number_format($pesanan->total, 0, ',', '.') }}</td>
												<td>{{ $pesanan->status }}</td>
												<td>
													<a href="{{ route('admin.pesanan.show', $pesanan->id) }}" class="btn btn-primary btn-sm">Detail</a>
													<a href="{{ route('admin.pesanan.show', $pesanan->id) }}?struk=1" class="btn btn-info btn-sm">Struk</a>
												</td>
											</tr>
											@empty
											<tr>
												<td colspan="7" class="text-center">Belum ada data pesanan.</td>
											</tr>
											@endforelse
										</tbody>
									</table>
								</div>
								{{ $pesanans->links('pagination::bootstrap-5') }}
							</div>
						</div>
					</div>
				</div>
            </div>
</div>
@endsection
