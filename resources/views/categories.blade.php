@extends('layout.master')

@section('content')
    <div class="product-section mt-150 mb-150">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2 text-center">
                    <div class="section-title">
                        <h3><span class="orange-text"> افضل </span>منتجاتنا </h3>
                    </div>
                </div>
            </div>




            <div class="product-section mt-150 mb-150">
                <div class="container">

                    <!-- الفلترة -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <div class="product-filters text-center">
                                <ul class="list-inline">
                                    @foreach ($categories as $item)
                                        <li class="list-inline-item" data-filter="._{{ $item->id }}">{{ $item->name }}
                                        </li>
                                    @endforeach
                                    <li class="list-inline-item active" data-filter="*">الكل</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- عرض المنتجات -->
                    <div class="row product-lists">
                        @foreach ($Products as $item)
                            <div class="col-lg-4 col-md-6 mb-4 text-center _{{ $item->category_id }}">
                                <div class="single-product-item">
                                    <div class="product-image mb-3">
                                        <a href="{{ url('products/' . $item->category_id) }}">
                                            <img src="{{ asset($item->image_path) }}"
                                                style="max-height: 180px; min-height: 180px; object-fit: contain; width: 100%;"
                                                alt="{{ $item->name }}">
                                        </a>
                                    </div>
                                    <h3 class="mb-2">{{ $item->name }}</h3>
                                    <p class="product-price mb-3" style="font-size: 14px;">
                                        {{ $item->quantity }} <br>
                                        Price: {{ $item->price }}$
                                    </p>
                                    <a href="cart.html" class="cart-btn">
                                        <i class="fas fa-shopping-cart"></i> Add to Cart
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>


                </div>
            </div>
        </div>
    </div>
@endsection
