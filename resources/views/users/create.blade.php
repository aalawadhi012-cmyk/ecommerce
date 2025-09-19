@extends('layout.master')

@section('content')
<div class="product-section mt-150 mb-150">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 offset-lg-3 text-center">
                <div class="section-title">
                    <h3><span class="orange-text">Add New</span> User</h3>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-6 offset-lg-3">
                <div class="contact-form" style="padding: 30px; border: 1px solid #ddd; border-radius: 10px; box-shadow: 0px 4px 12px rgba(0,0,0,0.1); background: #fff;">
                    <form method="POST" action="{{ route('users.store') }}">
                        @csrf
                        <p>
                            <input style="width: 100%" type="text" name="name" placeholder="Name" value="{{ old('name') }}">
                            <span class="text-danger">@error('name'){{ $message }}@enderror</span>
                        </p>
                        <p>
                            <input style="width: 100%" type="email" name="email" placeholder="Email" value="{{ old('email') }}">
                            <span class="text-danger">@error('email'){{ $message }}@enderror</span>
                        </p>
                        <p>
                            <input style="width: 100%" type="password" name="password" placeholder="Password">
                            <span class="text-danger">@error('password'){{ $message }}@enderror</span>
                        </p>
                        <p>
                            <input type="submit" value="Add User" style="width: 100%">
                        </p>
                    </form>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
