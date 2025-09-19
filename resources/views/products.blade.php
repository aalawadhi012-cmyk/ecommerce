@extends('layout.master')
@section('content')
    <div class="product-section mt-150 mb-150">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2 text-center">
                    <div class="section-title">
                        <h3><span class="orange-text"> افضل </span>منتجاتنا </h3>
                        <h5>اكتشف مجموعة مختارة من الإلكترونيات العصرية التي تجمع بين الجودة العالية والسعر المناسب. تصفح
                            منتجاتنا الآن واستمتع بتجربة تسوق سهلة ومميزة</h5>
                    </div>
                </div>
            </div>

            <div class="row">
                @foreach ($resulte as $item)
                    <div class="col-lg-4 col-md-6 text-center">
                        <div class="single-product-item"
                            style="max-height: 350px; padding: 10px; overflow: hidden; 
                        border: 1px solid #ccc; border-radius: 25px; 
                        box-shadow: 0 2px 5px rgba(0,0,0,0.1); 
                        transition: transform 0.3s, box-shadow 0.3s;"
                            onmouseover="this.style.transform='translateY(-5px) scale(1.03)'; this.style.boxShadow='0 8px 20px rgba(0,0,0,0.2)';"
                            onmouseout="this.style.transform='translateY(0) scale(1)'; this.style.boxShadow='0 2px 5px rgba(0,0,0,0.1)';">
                            <div class="product-image" style="margin-bottom: 10px;">
                                <a href="single-product.html">
                                    <img src="{{ asset($item->image_path) }}"
                                        style="max-height: 120px !important; min-height: 120px !important; object-fit: contain;"
                                        alt="">
                                </a>
                            </div>
                            <h3 style="font-size: 16px; margin: 5px 0;">{{ $item->name }}</h3>
                            <p class="product-price" style="font-size: 14px; margin: 5px 0;">
                                {{ $item->quantity }} <span></span> Price: {{ $item->price }}$
                            </p>
                            <a href="{{ route('cart.add', $item->id) }}" class="cart-btn"
                                style="font-size: 14px; padding: 5px 10px;">
                                <i class="fas fa-shopping-cart"></i> Add to Cart
                            </a>


                        </div>
                    </div>
                @endforeach
            </div>


        </div>
    </div>
@endsection
