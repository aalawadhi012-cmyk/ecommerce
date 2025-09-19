@extends("layout.master")
@section("content")
<div class="product-section mt-150 mb-150">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 offset-lg-2 text-center">
                <div class="section-title">    
                    <h3><span class="orange-text">{{ isset($product) ? 'تعديل' : 'إضافة' }}</span> منتج</h3>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12 mb-5 mb-lg-0">
                <div class="contact-form">
                    <form method="POST" action="{{ route('dashboard.products.store') }}" enctype="multipart/form-data">
                        @csrf
                        @if(isset($product))
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                        @endif

                        <p>
                            <input style="width: 100%" type="text" placeholder="اسم المنتج" name="name" 
                            value="{{ $product->name ?? old('name') }}">
                            <span class="text-danger">@error('name') {{ $message }} @enderror</span>
                        </p>

                        <p style="display: flex; gap:10px;">
                            <input style="width: 50%" type="number" placeholder="السعر" name="price" 
                            min="100" max="2000" value="{{ $product->price ?? old('price') }}">
                            <span class="text-danger">@error('price') {{ $message }} @enderror</span>

                            <input style="width: 50%" type="number" placeholder="الكمية" name="quantity" 
                            value="{{ $product->quantity ?? old('quantity') }}">
                            <span class="text-danger">@error('quantity') {{ $message }} @enderror</span>
                        </p>

                        <p>
                            <textarea name="description" cols="30" rows="5" placeholder="الوصف">{{ $product->description ?? old('description') }}</textarea>
                            <span class="text-danger">@error('description') {{ $message }} @enderror</span>
                        </p>

                        <p>
                            <select class="form-control" name="category_id">
                                @foreach ($allCategories as $item)
                                    <option value="{{ $item->id }}" {{ isset($product) && $product->category_id==$item->id ? 'selected' : '' }}>
                                        {{ $item->name }}
                                    </option>
                                @endforeach
                            </select>
                            <span class="text-danger">@error('category_id') {{ $message }} @enderror</span>
                        </p>

                        <p>
                            <input type="file" name="image_path" accept="image/*" onchange="previewImage(event)">
                            <span class="text-danger">@error('image_path') {{ $message }} @enderror</span>
                        </p>

                        <p>
                            <img id="imagePreview" src="{{ isset($product) ? asset($product->image_path) : '#' }}" 
                            style="display:{{ isset($product) ? 'block' : 'none' }}; max-width:200px; margin-top:10px; border:1px solid #ccc; padding:5px;">
                        </p>

                        <p>
                            <input type="submit" value="{{ isset($product) ? 'تحديث المنتج' : 'إضافة المنتج' }}">
                        </p>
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
