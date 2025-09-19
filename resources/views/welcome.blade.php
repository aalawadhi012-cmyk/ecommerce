@extends('layout.master')


@section('content')
<div class="hero-area hero-bg" style="background-image: url('{{ asset('assets/img/hero-electronics1.jpg') }}'); background-size: cover; background-position: center; background-repeat: no-repeat; height: 100vh;">
    <div class="container h-100">
        <div class="row h-100">
            <div class="col-lg-9 offset-lg-2 text-center d-flex align-items-center justify-content-center">
                <div class="hero-text">
                    <div class="hero-text-tablecell">
                        <p class="subtitle">Latest Electronics & Mobile Devices</p>
                        <h1>Discover Top Quality Gadgets</h1>
                        <div class="hero-btns">
                            <a href="/products" class="boxed-btn">Shop Now</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="product-section mt-150 mb-150">
		<div class="container">
			<div class="row">
				<div class="col-lg-8 offset-lg-2 text-center">
					<div class="section-title">	
						<h3><span class="orange-text">فئات </span>  المنتجات</h3>
						<p> منتجات إلكترونية حديثة تجمع بين الجودة والتقنية لتلبي كل احتياجاتك</p>
					</div>
				</div>
			</div>
  
        
			<div class="row">
          @foreach ($re as $item)
				
				<div class="col-lg-4 col-md-6 offset-md-3 offset-lg-0 text-center">
					<div class="single-product-item">
						<div class="product-image">
							<a href="/products/{{ $item->id}}"><img src="{{asset($item->image_path)}}" 
                style="max-height: 200px;min-height:200px"
                alt=""></a>
						</div>
						<h3>{{ $item->name }}</h3>
            <p>{{ $item->description }}</p>
						
						
					</div>
				</div>
          @endforeach
			</div>
		</div>
	</div>
<div class="product-section mt-150 mb-150">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 offset-lg-2 text-center">
                <div class="section-title">    
                    <h3><span class="orange-text">Latest</span> Products</h3>
                    <p>تابعوا أحدث الإصدارات الحصرية لأجهزة الجوال والإلكترونيات لدينا.</p>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- iPhone 15 -->
            <div class="col-lg-4 col-md-6 text-center">
                <div class="single-product-item">
                    <div class="product-image">
                        <a href="product-details.html">
                            <img src="assets\img\products\iphone_17_pro_max.webp" style="max-height: 200px; min-height: 200px" alt="iPhone 15 Pro Max">
                        </a>
                    </div>
                    <h3>iPhone 17 Pro Max</h3>
                    <p>أحدث إصدار من آبل مع كاميرا محسنة وأداء أسرع وتجربة استخدام لا مثيل لها.</p>
                    <p class="blog-meta">
                        <span class="author"><i class="fas fa-tag"></i> السعر: $1200</span>
                    </p>
                    <a href="product-details.html" class="read-more-btn">عرض التفاصيل <i class="fas fa-angle-right"></i></a>
                </div>
            </div>

            <!-- Samsung Galaxy S23 -->
            <div class="col-lg-4 col-md-6 text-center">
                <div class="single-product-item">
                    <div class="product-image">
                        <a href="product-details.html">
                            <img src="assets\img\products\1758221043_Samsung-Galaxy-S24-Ultra-5G.webp" style="max-height: 200px; min-height: 200px" alt="Samsung Galaxy S23">
                        </a>
                    </div>
                    <h3>Samsung Galaxy S24</h3>
                    <p>أحدث إصدار من سامسونج مع شاشة ديناميكية وأداء ممتاز وكاميرات متطورة لعشاق التقنية.</p>
                    <p class="blog-meta">
                        <span class="author"><i class="fas fa-tag"></i> السعر: $1100</span>
                    </p>
                    <a href="product-details.html" class="read-more-btn">عرض التفاصيل <i class="fas fa-angle-right"></i></a>
                </div>
            </div>

            <!-- Huawei P60 -->
            <div class="col-lg-4 col-md-6 offset-md-3 offset-lg-0 text-center">
                <div class="single-product-item">
                    <div class="product-image">
                        <a href="product-details.html">
                            <img src="assets\img\products\Huawei-P60-Pro-1.jpg" style="max-height: 200px; min-height: 200px" alt="Huawei P60">
                        </a>
                    </div>
                    <h3>Huawei P60</h3>
                    <p>أحدث إصدار من هواوي مع كاميرا قوية وتقنيات تصوير متقدمة وأداء سلس لتجربة مثالية.</p>
                    <p class="blog-meta">
                        <span class="author"><i class="fas fa-tag"></i> السعر: $950</span>
                    </p>
                    <a href="product-details.html" class="read-more-btn">عرض التفاصيل <i class="fas fa-angle-right"></i></a>
                </div>
            </div>
        </div>

  
    </div>
</div>

@endsection