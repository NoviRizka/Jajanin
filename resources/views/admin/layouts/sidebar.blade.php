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
                </ul>
				<div class="add-menu-sidebar">
					<img src="images/food-serving.png" alt="/">
					<p class="mb-3">Organize your menus through button bellow</p>
					<span class="fs-12 d-block mb-3">Lorem ipsum dolor sit amet</span>
					<a href="javascript:void(0)" class="btn btn-secondary btn-rounded" data-bs-toggle="modal" data-bs-target="#addOrderModalside" >+Add Menus</a>
				</div>
				<div class="copyright">
					<p><strong>Sego Restaurant Admin Dashboard</strong> © 2023 All Rights Reserved</p>
					<p>Made with <span class="heart"></span> by DexignZone</p>
				</div>
			</div>
        </div>