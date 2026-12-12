@extends('admin.layouts.app')
@section('content')
<div class="content-body">
			<div class="container-fluid">
				@if ($errors->any())
				<div class="alert alert-danger">{{ $errors->first() }}</div>
				@endif
				<form method="POST" action="{{ route('admin.restoran.update', $toko->id) }}" enctype="multipart/form-data">
					@csrf
					@method('PUT')
					<div class="row">
						<div class="col-xl-6">
							<div class="card">
								<div class="card-header border-0 pb-0">
									<h4 class="text-black fs-20 mb-0">Data Restoran</h4>
								</div>
								<div class="card-body">
									<div class="form-group mb-3">
										<label class="form-label">Nama Restoran</label>
										<input type="text" name="nama" class="form-control" value="{{ old('nama', $toko->nama) }}" required>
										@error('nama') <small class="text-danger">{{ $message }}</small> @enderror
									</div>
									<div class="form-group mb-3">
										<label class="form-label">Alamat</label>
										<input type="text" name="alamat" class="form-control" value="{{ old('alamat', $toko->alamat) }}" required>
										@error('alamat') <small class="text-danger">{{ $message }}</small> @enderror
									</div>
									<div class="form-group mb-3">
										<label class="form-label">Jam Buka</label>
										<input type="text" name="jam_buka" class="form-control" value="{{ old('jam_buka', $toko->jam_buka) }}" placeholder="08.00" required>
										@error('jam_buka') <small class="text-danger">{{ $message }}</small> @enderror
									</div>
									<div class="form-group mb-3">
										<label class="form-label">Jam Tutup</label>
										<input type="text" name="jam_tutup" class="form-control" value="{{ old('jam_tutup', $toko->jam_tutup) }}" placeholder="22.00" required>
										@error('jam_tutup') <small class="text-danger">{{ $message }}</small> @enderror
									</div>
									<div class="form-group mb-3">
										<label class="form-label">Estimasi Menit</label>
										<input type="number" name="estimasi_menit" class="form-control" value="{{ old('estimasi_menit', $toko->estimasi_menit) }}" min="0" required>
										@error('estimasi_menit') <small class="text-danger">{{ $message }}</small> @enderror
									</div>
									<div class="form-group mb-3">
										<label class="form-label">Rating</label>
										<input type="number" name="rating" class="form-control" value="{{ old('rating', $toko->rating) }}" min="0" max="5" step="0.1">
										@error('rating') <small class="text-danger">{{ $message }}</small> @enderror
									</div>
									<div class="form-group mb-3">
										<label class="form-label">Gambar</label>
										@if ($toko->gambar_url)
										<img src="{{ $toko->gambar_url }}" alt="{{ $toko->nama }}" class="img-fluid mb-3">
										@endif
										<input type="file" name="gambar" class="form-control">
										@error('gambar') <small class="text-danger">{{ $message }}</small> @enderror
									</div>
									<div class="form-group mb-3">
										<label class="form-label">Deskripsi</label>
										<textarea name="deskripsi" class="form-control" rows="3">{{ old('deskripsi', $toko->deskripsi) }}</textarea>
										@error('deskripsi') <small class="text-danger">{{ $message }}</small> @enderror
									</div>
									<button type="submit" class="btn btn-primary">Simpan</button>
									<a href="{{ route('admin.restoran.index') }}" class="btn btn-secondary">Batal</a>
								</div>
							</div>
						</div>
						<div class="col-xl-6">
							<div class="card">
								<div class="card-header border-0 pb-0">
									<h4 class="text-black fs-20 mb-0">Akun Pemilik</h4>
								</div>
								<div class="card-body">
									<div class="form-group mb-3">
										<label class="form-label">Nama Pemilik</label>
										<input type="text" class="form-control" value="{{ $toko->user->name ?? '-' }}" disabled>
									</div>
									<div class="form-group mb-3">
										<label class="form-label">Email</label>
										<input type="email" class="form-control" value="{{ $toko->user->email ?? '-' }}" disabled>
									</div>
									<small class="text-muted">Akun pemilik tidak diubah dari halaman ini.</small>
								</div>
							</div>
						</div>
					</div>
				</form>
            </div>
</div>
@endsection
