@extends('layout.master')

@section('content')
	<div class="product-section mt-150 mb-150">
		<div class="container">
			<div class="row">
				<div class="col-lg-8 offset-lg-2 text-center">
					<div class="section-title">	
						<h3><span class="orange-text"> التحكم </span>بالفئات </h3>
					</div>
				</div>
			</div>

            <div class="container mt-5 pt-3">
                <!-- صف الزر على اليمين -->
                <div class="d-flex justify-content-end align-items-center mb-4">
                    <a href="{{ route('dashboard.categories.add') }}" class="btn btn-success">
                        <i class="fas fa-plus"></i> إضافة فئة جديدة
                    </a>
                </div>

                <!-- عرض الفئات -->
                <div class="row">
                    @foreach ($categories as $item)
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="single-category-item p-3 text-center" 
                                 style="border:1px solid #ccc; border-radius:15px; box-shadow:0 2px 5px rgba(0,0,0,0.1);">

                                <!-- صورة الفئة -->
                                <div class="category-image mb-2">
                                    <img src="{{ asset($item->image_path ?? 'assets/img/categories/screens.jpg') }}" 
                                         style="max-height:150px; object-fit:contain; width:100%;" 
                                         alt="{{ $item->name }}">
                                </div>

                                <!-- اسم الفئة -->
                                <h5 class="mb-2">{{ $item->name }}</h5>

                                <!-- وصف الفئة -->
                                <p class="text-muted mb-3" style="font-size: 14px;">{{ $item->description }}</p>

                                <!-- أزرار التعديل والحذف -->
                                <div class="d-flex justify-content-around mt-2">
                                    <a href="{{ route('dashboard.categories.edit', $item->id) }}" class="btn btn-primary btn-sm px-3">
                                        <i class="fas fa-edit"></i> تعديل
                                    </a>

                                    <form action="{{ route('dashboard.categories.delete', $item->id) }}" method="POST" 
                                          onsubmit="return confirm('هل أنت متأكد من حذف الفئة؟');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm px-3">
                                            <i class="fas fa-trash-alt"></i> حذف
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
	</div>
@endsection
