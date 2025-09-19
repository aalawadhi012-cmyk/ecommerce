@extends('layout.master')

@section('content')
<div class="product-section mt-150 mb-150">
    <div class="container">

        <!-- العنوان -->
        <div class="row mb-3">
            <div class="col-12 text-center">
                <h3 class="section-title">
                    <span class="orange-text"><i class="fa fa-users"></i> Users</span> List
                </h3>
            </div>
        </div>

        <!-- رسالة نجاح -->
        @if(session('success'))
            <div class="row mb-3">
                <div class="col-12">
                    <div class="alert alert-success text-center">{{ session('success') }}</div>
                </div>
            </div>
        @endif

        <!-- الحاوية الرئيسية للجدول (في الوسط) -->
        <div class="row justify-content-center">
            <div class="col-lg-10 col-md-12">

                <!-- زر Add User فوق الجدول في الجهة اليمنى -->
                <div class="d-flex justify-content-end mb-2">
                    <a href="{{ route('users.create') }}" class="btn btn-orange" style="white-space: nowrap;">
                        <i class="fa fa-plus-circle"></i> Add New User
                    </a>
                </div>

                <!-- الجدول داخل Card -->
                <div class="card" style="padding:20px; border-radius:10px; box-shadow:0 4px 12px rgba(0,0,0,0.1); background: #fff;">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead class="thead-light">
                                <tr>
                                    <th><i class="fa fa-hashtag"></i> ID</th>
                                    <th><i class="fa fa-user"></i> Name</th>
                                    <th><i class="fa fa-envelope"></i> Email</th>
                                    <th><i class="fa fa-calendar"></i> Created At</th>
                                    <th><i class="fa fa-cogs"></i> Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($users as $user)
                                <tr>
                                    <td>{{ $user->id }}</td>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->created_at ? $user->created_at->format('Y-m-d') : '-' }}</td>
                                    <td class="d-flex flex-wrap">
                                        <!-- زر تعديل -->
                                        <a href="{{ route('users.edit', $user->id) }}" class="btn btn-primary btn-sm me-2 mb-1">
                                            <i class="fa fa-edit"></i> Edit
                                        </a>
                                        <!-- زر حذف -->
                                        <form action="{{ route('users.destroy', $user->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Are you sure you want to delete this user?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm mb-1">
                                                <i class="fa fa-trash"></i> Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>

                        @if($users->isEmpty())
                            <p class="text-center mt-3">No users found.</p>
                        @endif
                    </div> <!-- end table-responsive -->
                </div> <!-- end card -->

            </div> <!-- end col -->
        </div> <!-- end row -->

    </div> <!-- end container -->
</div>
@endsection
