@extends("layout.master")

@section("content")
<div class="product-section mt-150 mb-150">
	<div class="container">
		<div class="row">
			<div class="col-lg-6 offset-lg-3 text-center">
				<div class="section-title">	
					<h3><span class="orange-text">Login</span> Page</h3>
				</div>
			</div>
		</div>

		<div class="row">
			<div class="col-lg-4 offset-lg-4">
				<div class="contact-form" style="padding: 30px; border: 1px solid #ddd; border-radius: 10px; box-shadow: 0px 4px 12px rgba(0,0,0,0.1); background: #fff;">
					<form method="POST" action="/login">
						@csrf
						
						<p>
							<input style="width: 100%" type="email" name="email" id="email" placeholder="Email" value="{{ old('email') }}">
							<span class="text-danger">
								@error('email')
									{{ $message }}
								@enderror
							</span>
						</p>

						<p>
							<input style="width: 100%" type="password" name="password" id="password" placeholder="Password">
							<span class="text-danger">
								@error('password')
									{{ $message }}
								@enderror
							</span>
						</p>

						<p>
							<input type="submit" value="Login" style="width: 100%">
						</p>
					</form>
				</div>
			</div>
		</div>
	</div>
</div>
@endsection
