@extends('layouts.dashboard')

@section('title', content: 'Categories')

@section('breadcrumb')
@parent
<li class="breadcrumb-item"><a href="{{ route('dashboard.categories.index') }}">Categories</a></li>
<li class="breadcrumb-item active">Create</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title">Add New Category</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('dashboard.categories.store') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        @include('dashboard.categories._form', ['button_label' => 'Create Category'])

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection