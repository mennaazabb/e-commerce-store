@extends('layouts.dashboard')

@section('title', 'Store Settings')

@section('content')
<x-alert type="success" />

<form action="{{ route('dashboard.stores.update') }}" method="post" enctype="multipart/form-data">
    @csrf
    @method('patch')

    <div class="row">
        <div class="col-md-8">
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">General Information</h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label>Store Name</label>
                        <input type="text" name="name" class="form-control" value="{{ $store->name }}">
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" class="form-control" rows="4">{{ $store->description }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-outline card-info">
                <div class="card-header">
                    <h3 class="card-title">Store Brand</h3>
                </div>
                <div class="card-body">
                    <div class="form-group text-center">
                        <label class="d-block">Store Logo</label>
                        <img src="{{ asset('storage/' . $store->logo_image) }}" class="img-thumbnail mb-2" style="height: 100px">
                        <input type="file" name="logo_image" class="form-control-file">
                    </div>
                    <hr>
                    <div class="form-group text-center">
                        <label class="d-block">Cover Image</label>
                        <img src="{{ asset('storage/' . $store->cover_image) }}" class="img-thumbnail mb-2" style="height: 100px">
                        <input type="file" name="cover_image" class="form-control-file">
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary btn-block">Update Settings</button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection