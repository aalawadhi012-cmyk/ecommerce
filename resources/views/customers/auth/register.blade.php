@extends('layout.master')

@section('content')
<div class="product-section mt-150 mb-150">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 offset-lg-3 text-center">
                <div class="section-title">	
                    <h3><span class="orange-text">Create</span> Account</h3>
                    <p>Register to start shopping and enjoy our products.</p>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-6 offset-lg-3">
                <form action="{{ route('customer.register') }}" method="POST"
                      style="border:1px solid #ccc; border-radius:25px; padding:30px; box-shadow:0 2px 10px rgba(0,0,0,0.1);">
                    @csrf

                    <div class="form-group mb-3">
                        <label>Full Name</label>
                        <input type="text" name="name" class="form-control" placeholder="Enter your full name" required>
                    </div>

                    <div class="form-group mb-3">
                        <label>Email Address</label>
                        <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
                    </div>

                    <div class="form-group mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Enter a password" required>
                    </div>

                    <div class="form-group mb-3">
                        <label>Confirm Password</label>
                        <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm your password" required>
                    </div>

                    <button type="submit" class="cart-btn" style="width:100%; font-size:16px; padding:10px;">
                        <i class="fas fa-user-plus"></i> Register
                    </button>

                    <p class="mt-3 text-center">
                        Already have an account? 
                        <a href="{{ route('customer.login') }}" style="color:#ff7c08;">Login here</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
