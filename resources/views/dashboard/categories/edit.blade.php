@extends('layouts.dashboard')

@section('title', content: 'Edit Category')

@section('breadcrumb')
@parent
<li class="breadcrumb-item active">Categories</li>
<li class="breadcrumb-item active">Edit Categories</li>

@endsection

@section('content')
<div class="card card-info card-outline">
    <div class="card-header">
        <h3 class="card-title">Edit: {{ $category->name }}</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('dashboard.categories.update', $category->id) }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('put')

            @include('dashboard.categories._form', [
            'button_label' => 'Update Product'
            ])

        </form>
    </div>
</div>
@endsection