@extends('layouts.dashboard')

@section('title', 'Create Product')

@section('breadcrumb')
@parent
<li class="breadcrumb-item"><a href="{{ route('dashboard.products.index') }}">Products</a></li>
<li class="breadcrumb-item active">Create Product</li>
@endsection

@section('content')

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title">Add New Product</h3>
                </div>
                <div class="card-body">
                    {{-- enctype="multipart/form-data" ضرورية جداً لأننا نرفع صور --}}
                    <form action="{{ route('dashboard.products.store') }}" method="post" enctype="multipart/form-data">
                        @csrf

                        {{-- استدعاء ملف الفورم المشترك --}}
                        @include('dashboard.products._form', [
                        'button_label' => 'Create Product'
                        ])

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection