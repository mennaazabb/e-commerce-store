@extends('layouts.dashboard')

@section('title', 'Edit Product')

@section('breadcrumb')
@parent
<li class="breadcrumb-item"><a href="{{ route('dashboard.products.index') }}">Products</a></li>
<li class="breadcrumb-item active">Edit Product</li>
@endsection

@section('content')

<div class="card card-info card-outline">
    <div class="card-header">
        <h3 class="card-title">Edit: {{ $product->name }}</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('dashboard.products.update', $product->id) }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('put') {{-- مهم جداً في عملية الـ Update --}}

            @include('dashboard.products._form', [
            'button_label' => 'Update Product'
            ])

        </form>
    </div>
</div>

@endsection