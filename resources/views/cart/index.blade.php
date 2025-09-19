@extends('layout.master')

@section('content')
<div class="product-section mt-150 mb-150">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 offset-lg-2 text-center">
                <div class="section-title">
                    <h3><span class="orange-text">Your</span> Cart</h3>
                    <p>Manage your selected products before checkout</p>
                </div>

                {{-- زر تسجيل خروج العميل يظهر فقط إذا مسجل دخول --}}
                @auth('client')
                    <form action="{{ route('client.logout') }}" method="POST" style="margin-bottom:15px;">
                        @csrf
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-sign-out-alt"></i> تسجيل خروج
                        </button>
                    </form>
                @endauth
            </div>
        </div>

        <div class="row">
            @if($cartItems->isEmpty())
                <div class="col-lg-12 text-center">
                    <p>Your cart is empty. <a href="/">Continue Shopping</a></p>
                </div>
            @else
                <table class="table table-bordered text-center" 
                       style="border-radius:15px; overflow:hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                    <thead class="thead-dark">
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cartItems as $item)
                            <tr>
                                <td>{{ $item->product->name }}</td>
                                <td>${{ $item->product->price }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>${{ $item->product->price * $item->quantity }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="text-right mt-3">
                    <a href="/checkout" class="cart-btn" style="font-size:16px; padding:10px 20px;">
                        <i class="fas fa-credit-card"></i> Proceed to Checkout
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
