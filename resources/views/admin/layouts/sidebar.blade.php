<div class="deznav">
            <div class="deznav-scroll dz-scroll">
				<ul class="metismenu" id="menu">
                    <li><a class="ai-icon" href="{{ route('admin.dashboard') }}" aria-expanded="false">
							<i class="flaticon-381-networking"></i>
							<span class="nav-text">Dashboard</span>
						</a></li>
                    @if (auth()->user()->isAdmin())
                    <li><a class="ai-icon" href="{{ route('admin.pelanggan.index') }}" aria-expanded="false">
							<i class="flaticon-381-heart"></i>
							<span class="nav-text">Data Pelanggan</span>
						</a></li>
                    <li><a class="ai-icon" href="{{ route('admin.restoran.index') }}" aria-expanded="false">
							<i class="flaticon-381-network"></i>
							<span class="nav-text">Data Restoran</span>
						</a></li>
                    <li><a class="ai-icon" href="{{ route('admin.kategori.index') }}" aria-expanded="false">
							<i class="flaticon-381-layer-1"></i>
							<span class="nav-text">Kategori</span>
						</a></li>
                    @endif
                    <li><a class="ai-icon" href="{{ route('admin.menu.index') }}" aria-expanded="false">
							<i class="flaticon-381-file"></i>
							<span class="nav-text">Menu</span>
						</a></li>
                    <li><a class="ai-icon" href="{{ route('admin.pesanan.index') }}" aria-expanded="false">
							<i class="flaticon-381-television"></i>
							<span class="nav-text">Pesanan</span>
						</a></li>
                    @if (auth()->user()->isRestoran())
                    <li><a class="ai-icon" href="{{ route('admin.restoran.profil') }}" aria-expanded="false">
							<i class="flaticon-381-network"></i>
							<span class="nav-text">Profil Restoran</span>
						</a></li>
                    @endif
                </ul>
				<div class="add-menu-sidebar">
					<img src="images/food-serving.png" alt="/">
					<p class="mb-3">Kelola menu Anda melalui tombol di bawah ini</p>
					<span class="fs-12 d-block mb-3">Atur menu restoran Anda dengan mudah</span>
					<a href="javascript:void(0)" class="btn btn-secondary btn-rounded" data-bs-toggle="modal" data-bs-target="#addOrderModalside" >+Tambah Menu</a>
				</div>
				<div class="copyright">
					<p><strong>Jajanin</strong> © 2026</p>
					<p>Dibuat dengan <span class="heart"></span> oleh Tim Jajanin</p>
				</div>
			</div>
        </div>