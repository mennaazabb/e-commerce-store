@extends('layouts.dashboard')

@section('title', 'Categories')

@section('breadcrumb')
@parent
<li class="breadcrumb-item active">Categories</li>
@endsection

@section('content')

<div class="mb-4 d-flex justify-content-between">
    <div>
        <a href="{{ route('dashboard.categories.create') }}" class="btn btn-sm btn-outline-primary mr-2">
            <i class="fas fa-plus"></i> Create Category
        </a>
        <a href="{{ route('dashboard.categories.trash') }}" class="btn btn-sm btn-outline-dark">
            <i class="fas fa-trash-alt"></i> Trash
        </a>
    </div>
</div>

<x-alert type="success" />
<x-alert type="info" />

<div class="card card-outline card-primary">
    <div class="card-header">
        <form action="{{ URL::current() }}" method="get" class="row g-2">
            <div class="col-md-4">
                <x-form.input name="name" placeholder="Category Name..." :value="request('name')" />
            </div>
            <div class="col-md-3">
                <select name="status" class="form-control">
                    <option value="">All Status</option>
                    <option value="active" @selected(request('status')=='active' )>Active</option>
                    <option value="archived" @selected(request('status')=='archived' )>Archived</option>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100"><i class="fas fa-filter"></i> Filter</button>
            </div>
        </form>
    </div>

    <div class="card-body p-0">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Parent</th>
                    <th>Products</th>
                    <th>Status</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                <tr>
                    <td><img src="{{ $category->image_url }}" alt="" height="40" class="img-thumbnail"></td>
                    <td>{{ $category->id }}</td>
                    <td><a href="{{route('dashboard.categories.show', $category->id)}}"><strong>{{ $category->name }}</strong></a></td>
                    <td>{{ $category->parent->name ?? 'Main Category' }}</td>
                    <td><span class="badge badge-info">{{ $category->products_count }}</span></td>
                    <td>
                        <span class="badge badge-{{ $category->status == 'active' ? 'success' : 'secondary' }}">
                            {{ ucfirst($category->status) }}
                        </span>
                    </td>
                    <td>{{ $category->created_at->format('Y-m-d') }}</td>
                    <td>
                        <div class="d-flex">
                            <a href="{{ route('dashboard.categories.edit', $category->id) }}"
                                class="btn btn-sm btn-outline-success mr-2"><i class="fas fa-edit"></i></a>

                            <form action="{{ route('dashboard.categories.destroy', $category->id) }}" method="post">
                                @csrf
                                @method('delete')
                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center p-4 text-muted">No categories defined.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer clearfix">
        {{ $categories->withQueryString()->links() }}
    </div>
</div>
@endsection