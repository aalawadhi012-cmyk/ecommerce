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

            <div class="container mt-5">
                <div class="d-flex justify-content-end align-items-end mb-3">
                    <a href="{{ route('dashboard.products.add') }}" class="btn btn-success">
                        <i class="fas fa-plus"></i> إضافة منتج جديد
                    </a>
                </div>
            </div>

            <div class="row">
                @foreach ($resulte as $item)
                    <div class="col-lg-4 col-md-6 text-center mb-4">
                        <div class="single-product-item p-3"
                            style="border:1px solid #ccc; border-radius:15px; box-shadow:0 2px 5px rgba(0,0,0,0.1);">

                            <!-- الصورة -->
                            <div class="product-image mb-2">
                                <img src="{{ asset($item->image_path) }}" style="max-height:120px; object-fit:contain;"
                                    alt="">
                            </div>

                            <!-- الاسم -->
                            <h5>{{ $item->name }}</h5>

                            <!-- السعر بخط أصغر وغامق شوي -->
                            <p style="font-size: 0.9rem; font-weight:600; margin-bottom:5px;">
                                السعر: {{ $item->price }}$
                            </p>

                            <!-- الكمية -->
                            <p style="margin-bottom:10px;">الكمية: {{ $item->quantity }}</p>

                            <!-- الأزرار -->
                            <div class="d-flex mt-2" style="gap: 10px;justify-content: space-between">
                                <a href="{{ route('dashboard.products.edit', $item->id) }}" class="btn btn-primary"
                                    style="font-size: 14px; padding: 8px 16px;">
                                    <i class="fas fa-edit"></i> تعديل
                                </a>

                                <form action="{{ route('dashboard.products.delete', $item->id) }}" method="POST"
                                    onsubmit="return confirm('هل أنت متأكد من حذف المنتج؟');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger"
                                        style="font-size: 14px; padding: 8px 16px; mb-3">
                                        <i class="fas fa-trash-alt"></i> حذف
                                    </button>
                                </form>
                            </div>


                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endsection
