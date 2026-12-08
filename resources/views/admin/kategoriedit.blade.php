@extends('admin.layouts.app')
@section('content')
<div class="content-body">
			<div class="container-fluid">
				@if ($errors->any())
				<div class="alert alert-danger">{{ $errors->first() }}</div>
				@endif
				<div class="row">
					<div class="col-xl-12">
						<div class="card">
							<div class="card-header border-0 pb-0">
								<h4 class="text-black fs-20 mb-0">Edit Kategori</h4>
							</div>
							<div class="card-body">
								<form method="POST" action="{{ route('admin.kategori.update', $kategori->id) }}">
									@csrf
									@method('PUT')
									<div class="form-group mb-3">
										<label class="form-label">Nama Kategori</label>
										<input type="text" name="nama" class="form-control" value="{{ old('nama', $kategori->nama) }}" required>
										@error('nama') <small class="text-danger">{{ $message }}</small> @enderror
									</div>
									<button type="submit" class="btn btn-primary">Simpan</button>
									<a href="{{ route('admin.kategori.index') }}" class="btn btn-secondary">Batal</a>
								</form>
							</div>
						</div>
					</div>
				</div>
            </div>
</div>
@endsection
