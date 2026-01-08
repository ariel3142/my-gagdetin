<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<title>Studio | Register</title>
	<meta name="viewport" content="width=device-width, initial-scale=1">
	
	<link href="{{ asset('admin-assets/assets/css/vendor.min.css') }}" rel="stylesheet">
	<link href="{{ asset('admin-assets/assets/css/app.min.css') }}" rel="stylesheet">
</head>
<body>

<div id="app" class="app app-full-height app-without-header">

	<div class="login">

		<div class="login-content">

			<form method="POST" action="{{ route('register') }}">
				@csrf
				
				<h1 class="text-center">Sign Up</h1>

				<div class="text-muted text-center mb-4">
					Create your account below
				</div>

				<div class="mb-3">
					<label class="form-label">Full Name</label>
					<input type="text" name="name" class="form-control form-control-lg fs-15px" placeholder="John Doe" required>
				</div>

				<div class="mb-3">
					<label class="form-label">Email Address</label>
					<input type="email" name="email" class="form-control form-control-lg fs-15px" placeholder="user@email.com" required>
				</div>

				<div class="mb-3">
					<label class="form-label">Password</label>
					<input type="password" name="password" class="form-control form-control-lg fs-15px" placeholder="Enter password" required>
				</div>

				<div class="mb-3">
					<label class="form-label">Confirm Password</label>
					<input type="password" name="password_confirmation" class="form-control form-control-lg fs-15px" placeholder="Repeat password" required>
				</div>

				{{-- default role = user --}}
				<input type="hidden" name="role" value="user">

				<button type="submit" class="btn btn-theme btn-lg d-block w-100 fw-500 mb-3">
					Create Account
				</button>

				<div class="text-center text-muted">
					Already have an account? <a href="{{ route('login') }}">Sign in</a>.
				</div>

			</form>

		</div>

	</div>
</div>

<script src="/admin-assets/assets/js/vendor.min.js"></script>
<script src="/admin-assets/assets/js/app.min.js"></script>

</body>
</html>
