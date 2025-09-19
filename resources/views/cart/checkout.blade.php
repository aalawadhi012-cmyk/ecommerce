@extends('layout.master')

@section('content')
    <div class="product-section mt-150 mb-150">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2 text-center">
                    <div class="section-title">
                        <h3><span class="orange-text">Checkout</span> Page</h3>
                        <p>Review your order and proceed to payment</p>
                    </div>
                </div>
            </div>

            <div class="row">
                @if ($cartItems->isEmpty())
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
                            @php $grandTotal = 0; @endphp
                            @foreach ($cartItems as $item)
                                @php $total = $item->product->price * $item->quantity; @endphp
                                <tr>
                                    <td>{{ $item->product->name }}</td>
                                    <td>${{ $item->product->price }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>${{ $total }}</td>
                                </tr>
                                @php $grandTotal += $total; @endphp
                            @endforeach
                            <tr>
                                <td colspan="3"><strong>Grand Total</strong></td>
                                <td><strong>${{ $grandTotal }}</strong></td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="text-center mt-3">
                        <button onclick="window.location='{{ route('checkout') }}'" class="cart-btn"
                            style="font-size:16px; padding:10px 20px;">
                            <i class="fas fa-credit-card"></i> Proceed to Payment
                        </button>


                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
