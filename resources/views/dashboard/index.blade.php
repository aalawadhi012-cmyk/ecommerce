@extends('layout.master')

@section('content')
    <div class="product-section mt-150 mb-150">
        <div class="container">

            <!-- العنوان -->
            <div class="row">
                <div class="col-lg-8 offset-lg-2 text-center">
                    <div class="section-title">
                        <h3><span class="orange-text">Dashboard</span> Overview</h3>
                    </div>
                </div>
            </div>


            @auth
                <a class="login-btn" href="{{ route('logout') }}"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();" style="margin-left: 15px;">
                    <i class="fas fa-sign-out-alt"></i> تسجيل الخروج
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            @endauth

            <!-- البطاقات -->
            <div class="row text-center mt-4">

                <!-- عدد المستخدمين -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <a href="/users/showuser" style="text-decoration:none; color:inherit;">
                        <div class="card"
                            style="padding:20px; border-radius:10px; box-shadow:0 4px 12px rgba(0,0,0,0.1);">
                            <h5 class="orange-text"><i class="fa fa-users"></i> Users</h5>
                            <h2>{{ $usersCount }}</h2>
                        </div>
                    </a>
                </div>

                <!-- عدد الفئات -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <a href="{{ Url('/dashboard/categories') }}" style="text-decoration:none; color:inherit;">
                        <div class="card"
                            style="padding:20px; border-radius:10px; box-shadow:0 4px 12px rgba(0,0,0,0.1);">
                            <h5 class="orange-text"><i class="fa fa-list"></i> Categories</h5>
                            <h2>{{ $categoriesCount }}</h2>
                        </div>
                    </a>
                </div>

                <!-- عدد المنتجات -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <a href="{{ Url('/dashboard/products') }}" style="text-decoration:none; color:inherit;">
                        <div class="card"
                            style="padding:20px; border-radius:10px; box-shadow:0 4px 12px rgba(0,0,0,0.1);">
                            <h5 class="orange-text"><i class="fa fa-box"></i> Products</h5>
                            <h2>{{ $productsCount }}</h2>
                        </div>
                    </a>
                </div>

            </div>

        </div>
    </div>
@endsection
