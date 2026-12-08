@extends('admin.layouts.app')
@section('content')
<div class="content-body">
			<div class="container-fluid">
				@if (session('error'))
				<div class="alert alert-danger">{{ session('error') }}</div>
				@endif
				@if ($errors->any())
				<div class="alert alert-danger">{{ $errors->first() }}</div>
				@endif
				<div class="row">
					<div class="col-xl-12">
						<div class="card">
							<div class="card-header border-0 pb-0">
								<h4 class="text-black fs-20 mb-0">Edit Menu</h4>
							</div>
							<div class="card-body">
								<form method="POST" action="{{ route('admin.menu.update', $menu->id) }}">
									@csrf
									@method('PUT')
									<div class="form-group mb-3">
										<label class="form-label">Nama Menu</label>
										<input type="text" name="nama" class="form-control" value="{{ old('nama', $menu->nama) }}" required>
										@error('nama') <small class="text-danger">{{ $message }}</small> @enderror
									</div>
									<div class="form-group mb-3">
										<label class="form-label">Kategori</label>
										<select name="kategori_id" class="form-select" required>
											<option value="">-- Pilih Kategori --</option>
											@foreach ($kategoris as $kategori)
											<option value="{{ $kategori->id }}" @selected((string) old('kategori_id', $menu->kategori_id) === (string) $kategori->id)>{{ $kategori->nama }}</option>
											@endforeach
										</select>
										@error('kategori_id') <small class="text-danger">{{ $message }}</small> @enderror
									</div>
									@if (auth()->user()->isAdmin())
									<div class="form-group mb-3">
										<label class="form-label">Toko</label>
										<select name="toko_id" class="form-select" required>
											<option value="">-- Pilih Toko --</option>
											@foreach ($tokos as $toko)
											<option value="{{ $toko->id }}" @selected((string) old('toko_id', $menu->toko_id) === (string) $toko->id)>{{ $toko->nama }}</option>
											@endforeach
										</select>
										@error('toko_id') <small class="text-danger">{{ $message }}</small> @enderror
									</div>
									@else
									<div class="form-group mb-3">
										<label class="form-label">Toko</label>
										<input type="text" class="form-control" value="{{ auth()->user()->toko->nama ?? '-' }}" disabled>
										<small class="text-black">Menu otomatis terhubung ke toko Anda.</small>
									</div>
									@endif
									<div class="form-group mb-3">
										<label class="form-label">Harga</label>
										<input type="number" name="harga" class="form-control" value="{{ old('harga', $menu->harga) }}" min="0" required>
										@error('harga') <small class="text-danger">{{ $message }}</small> @enderror
									</div>
									<div class="form-group mb-3">
										<label class="form-label">Deskripsi</label>
										<textarea name="deskripsi" class="form-control" rows="3">{{ old('deskripsi', $menu->deskripsi) }}</textarea>
										@error('deskripsi') <small class="text-danger">{{ $message }}</small> @enderror
									</div>
									<div class="form-group mb-3">
										<label class="form-label">Gambar</label>
										<input type="text" name="gambar" class="form-control" value="{{ old('gambar', $menu->gambar) }}" placeholder="menu/nasi-goreng.jpg">
										@error('gambar') <small class="text-danger">{{ $message }}</small> @enderror
									</div>
									<div class="form-check mb-3">
										<input type="checkbox" name="tersedia" id="tersedia" class="form-check-input" value="1" @checked(old('tersedia', $menu->tersedia))>
										<label class="form-check-label" for="tersedia">Tersedia</label>
									</div>
									<button type="submit" class="btn btn-primary">Simpan</button>
									<a href="{{ route('admin.menu.index') }}" class="btn btn-secondary">Batal</a>
								</form>
							</div>
						</div>
					</div>
				</div>
            </div>
</div>
@endsection
