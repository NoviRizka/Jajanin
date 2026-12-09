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
				@if ($errors->any())
				<div class="alert alert-danger">{{ $errors->first() }}</div>
				@endif
				<form method="POST" action="{{ route('admin.restoran.profil.update') }}" enctype="multipart/form-data">
					@csrf
					@method('PUT')
					<div class="row">
						<div class="col-xl-6">
							<div class="card">
								<div class="card-header border-0 pb-0">
									<h4 class="text-black fs-20 mb-0">Profil Restoran</h4>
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
										<label class="form-label">Deskripsi</label>
										<textarea name="deskripsi" class="form-control" rows="3">{{ old('deskripsi', $toko->deskripsi) }}</textarea>
										@error('deskripsi') <small class="text-danger">{{ $message }}</small> @enderror
									</div>
									<button type="submit" class="btn btn-primary">Simpan</button>
								</div>
							</div>
						</div>
						<div class="col-xl-6">
							<div class="card">
								<div class="card-header border-0 pb-0">
									<h4 class="text-black fs-20 mb-0">Foto Restoran</h4>
								</div>
								<div class="card-body">
									@if ($toko->gambar_url)
									<img src="{{ $toko->gambar_url }}" alt="{{ $toko->nama }}" class="img-fluid mb-3">
									@endif
									<div class="form-group mb-3">
										<label class="form-label">Ganti Foto</label>
										<input type="file" name="foto" class="form-control" accept="image/*">
										@error('foto') <small class="text-danger">{{ $message }}</small> @enderror
									</div>
								</div>
							</div>
						</div>
					</div>
				</form>
            </div>
</div>
@endsection
