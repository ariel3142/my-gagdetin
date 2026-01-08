		<!-- BEGIN #sidebar -->
		<div id="sidebar" class="app-sidebar">
			<!-- BEGIN scrollbar -->
			<div class="app-sidebar-content" data-scrollbar="true" data-height="100%">
				<!-- BEGIN menu -->
				<div class="menu">
					<div class="menu-header">Navigation</div>
					<div class="menu-item active">
						<a href="{{ route('admin.dashboard') }}" class="menu-link">
							<span class="menu-icon"><i class="fa fa-laptop"></i></span>
							<span class="menu-text">Dashboard</span>
						</a>
					</div>
					<div class="menu-divider"></div>
					<div class="menu-header">Components</div>
					<div class="menu-item">
						<a href="https://maps.app.goo.gl/MivmbgYZbMwZqqUV9" class="menu-link">
							<span class="menu-icon"><i class="fa fa-map-marker-alt"></i></span>
							<span class="menu-text">Map</span>
						</a>
					</div>
					<div class="menu-item">
						<a href="{{ route('landing') }}" target="_blank" class="menu-link">
							<span class="menu-icon"><i class="fa fa-crown"></i></span>
							<span class="menu-text">Landing Page</span>
						</a>
					</div>	
					<div class="menu-item">
					<a href="{{ route('admin.products.index') }}" class="menu-link">
							<span class="menu-icon"><i class="fa fa-mobile-alt"></i></span>
							<span class="menu-text">Products</span>
						</a>
					</div>
					<div class="menu-item">
					<a href="{{ route('admin.payments.index') }}" class="menu-link">
							<span class="menu-icon"><i class="fa-solid fa-credit-card"></i></span>
							<span class="menu-text">Manage Payments</span>
						</a>
					</div>
					<div class="menu-divider"></div>
					<div class="menu-header">Users</div>
					<div class="menu-item">
	                    <a href="profile.html" class="menu-link">
		                <span class="menu-icon"><i class="fa fa-user-circle"></i></span>
		                <span class="menu-text">Profile</span>
	                    </a>
                    </div>

                    <div class="menu-item">
	                    <a href="{{ route('logout') }}" class="menu-link">
		                    <span class="menu-icon"><i class="fa fa-power-off"></i></span>
		                    <span class="menu-text">Logout</span>
	                    </a>
                    </div>
				</div>
				<!-- END menu -->
			</div>
			<!-- END scrollbar -->
			
			<!-- BEGIN mobile-sidebar-backdrop -->
			<button class="app-sidebar-mobile-backdrop" data-dismiss="sidebar-mobile"></button>
			<!-- END mobile-sidebar-backdrop -->
		</div>
		<!-- END #sidebar -->