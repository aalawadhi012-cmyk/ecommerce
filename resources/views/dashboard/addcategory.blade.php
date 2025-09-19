@extends('layout.master')
@section('content')

<div class="product-section mt-150 mb-150">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 offset-lg-2 text-center">
                <div class="section-title">    
                    <h3><span class="orange-text"> {{ isset($category) ? 'تعديل' : 'إضافة' }} </span>الفئة </h3>
                </div>
            </div>
        </div>

        <div class="row justify-content-center mt-4">
            <div class="col-lg-6">
                <div class="card p-4 shadow-sm">
                    <h3 class="text-center mb-4">{{ isset($category) ? 'تعديل الفئة' : 'إضافة فئة جديدة' }}</h3>

                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <form method="POST" action="{{ route('dashboard.categories.store') }}" enctype="multipart/form-data">
                        @csrf
                        @if(isset($category))
                            <input type="hidden" name="category_id" value="{{ $category->id }}">
                        @endif

                        <div class="mb-3">
                            <label for="name" class="form-label">اسم الفئة</label>
                            <input type="text" name="name" id="name" class="form-control"
                                   value="{{ $category->name ?? old('name') }}">
                            <span class="text-danger">@error('name') {{ $message }} @enderror</span>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">وصف الفئة</label>
                            <textarea name="description" id="description" class="form-control" rows="4"
                                      placeholder="اكتب وصف الفئة هنا">{{ $category->description ?? old('description') }}</textarea>
                            <span class="text-danger">@error('description') {{ $message }} @enderror</span>
                        </div>

                        <div class="mb-3">
                            <label for="image_path" class="form-label">صورة الفئة</label>
                            <input type="file" name="image_path" id="image_path" class="form-control" accept="image/*" onchange="previewImage(event)">
                            <span class="text-danger">@error('image_path') {{ $message }} @enderror</span>
                        </div>

                        <div class="mb-3 text-center">
                            <img id="imagePreview" src="{{ isset($category) ? asset($category->image_path) : '#' }}"
                                 style="display:{{ isset($category) ? 'block' : 'none' }}; max-width:200px; margin-top:10px; border:1px solid #ccc; padding:5px;">
                        </div>

                        <div class="d-flex justify-content-center gap-3">
                            <button type="submit" class="btn btn-success px-4">
                                <i class="fas fa-check"></i> {{ isset($category) ? 'تحديث' : 'إضافة' }}
                            </button>
                            <a href="{{ route('dashboard.categories') }}" class="btn btn-secondary px-4">
                                <i class="fas fa-arrow-left"></i> إلغاء
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function previewImage(event) {
    const reader = new FileReader();
    reader.onload = function(){
        const output = document.getElementById('imagePreview');
        output.src = reader.result;
        output.style.display = 'block';
    };
    reader.readAsDataURL(event.target.files[0]);
}
</script>

@endsection
