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
								<h4 class="text-black fs-20 mb-0">Detail Pesanan</h4>
							</div>
							<div class="card-body">
								<div class="table-responsive">
									<table class="table table-responsive-md">
										<tbody>
											<tr>
												<th><strong>Kode Pesanan</strong></th>
												<td>{{ $pesanan->kode_pesanan }}</td>
											</tr>
											<tr>
												<th><strong>Pelanggan</strong></th>
												<td>{{ $pesanan->user->name ?? '-' }}</td>
											</tr>
											<tr>
												<th><strong>No HP</strong></th>
												<td>{{ $pesanan->no_hp }}</td>
											</tr>
											<tr>
												<th><strong>Toko</strong></th>
												<td>{{ $pesanan->toko->nama ?? '-' }}</td>
											</tr>
											<tr>
												<th><strong>Alamat Kirim</strong></th>
												<td>{{ $pesanan->alamat_kirim }}</td>
											</tr>
											<tr>
												<th><strong>Catatan</strong></th>
												<td>{{ $pesanan->catatan ?? '-' }}</td>
											</tr>
											<tr>
												<th><strong>Metode Bayar</strong></th>
												<td>{{ $pesanan->metode_bayar }}</td>
											</tr>
											<tr>
												<th><strong>Bukti Bayar</strong></th>
												<td>{{ $pesanan->sudahUploadBukti() ? 'Sudah diunggah' : 'Belum diunggah' }}</td>
											</tr>
											<tr>
												<th><strong>Status</strong></th>
												<td>{{ $pesanan->status }}</td>
											</tr>
											<tr>
												<th><strong>Total</strong></th>
												<td>Rp {{ number_format($pesanan->total, 0, ',', '.') }}</td>
											</tr>
										</tbody>
									</table>
								</div>
								<div class="table-responsive">
									<table class="table table-responsive-md">
										<thead>
											<tr>
												<th><strong>No</strong></th>
												<th><strong>Menu</strong></th>
												<th><strong>Jumlah</strong></th>
												<th><strong>Harga</strong></th>
												<th><strong>Subtotal</strong></th>
											</tr>
										</thead>
										<tbody>
											@forelse ($pesanan->details as $detail)
											<tr>
												<td>{{ $loop->iteration }}</td>
												<td>{{ $detail->menu->nama ?? '-' }}</td>
												<td>{{ $detail->jumlah }}</td>
												<td>Rp {{ number_format($detail->harga, 0, ',', '.') }}</td>
												<td>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
											</tr>
											@empty
											<tr>
												<td colspan="5" class="text-center">Belum ada detail menu.</td>
											</tr>
											@endforelse
										</tbody>
									</table>
								</div>
								@if ($pesanan->status === 'menunggu')
								<form method="POST" action="{{ route('admin.pesanan.bayar', $pesanan->id) }}" class="d-inline">
									@csrf
									@method('PATCH')
									<button type="submit" class="btn btn-primary">Tandai Dibayar</button>
								</form>
								<form method="POST" action="{{ route('admin.pesanan.tolak', $pesanan->id) }}" class="d-inline">
									@csrf
									@method('PATCH')
									<button type="submit" class="btn btn-danger">Tolak</button>
								</form>
								@endif
								@if ($pesanan->status === 'diproses')
								<form method="POST" action="{{ route('admin.pesanan.status', $pesanan->id) }}" class="d-inline">
									@csrf
									@method('PATCH')
									<input type="hidden" name="status" value="diantar">
									<button type="submit" class="btn btn-primary">Tandai Diantar</button>
								</form>
								@endif
								@if ($pesanan->status === 'diantar')
								<form method="POST" action="{{ route('admin.pesanan.status', $pesanan->id) }}" class="d-inline">
									@csrf
									@method('PATCH')
									<input type="hidden" name="status" value="selesai">
									<button type="submit" class="btn btn-primary">Tandai Selesai</button>
								</form>
								@endif
								<button type="button" id="btn-lihat-struk" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#modalStruk">Lihat Struk</button>
								<a href="{{ route('admin.pesanan.index') }}" class="btn btn-secondary">Kembali</a>
							</div>
						</div>
					</div>
				</div>
            </div>
</div>

@include('partials.struk-modal', ['pesanan' => $pesanan, 'tema' => 'admin'])
@endsection
