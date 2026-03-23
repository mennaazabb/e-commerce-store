@extends('layouts.dashboard')

@section('title', 'Products')

@section('breadcrumb')
@parent
<li class="breadcrumb-item active">Products</li>
@endsection

@section('content')

<div class="mb-4">
    <a href="{{ route('dashboard.products.create') }}" class="btn btn-sm btn-outline-primary">
        <i class="fas fa-plus"></i> Create Product
    </a>
</div>

<x-alert type="success" />
<x-alert type="info" />

<div class="card card-outline card-primary">
    <div class="card-header">
        <form action="{{ URL::current() }}" method="get" class="row g-2">
            <div class="col-md-4">
                <input type="text" name="search" placeholder="Product Name..." class="form-control" value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-control">
                    <option value="">All Status</option>
                    <option value="active" @selected(request('status')=='active' )>Active</option>
                    <option value="draft" @selected(request('status')=='draft' )>Draft</option>
                    <option value="archived" @selected(request('status')=='archived' )>Archived</option>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100"><i class="fas fa-search"></i> Filter</button>
            </div>
        </form>
    </div>

    <div class="card-body p-0">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Qty</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr>
                    <td><img src="{{ $product->image_url }}" width="50" class="img-thumbnail"></td>
                    <td><strong>{{ $product->name }}</strong></td>
                    <td>{{ $product->category->name ?? '-' }}</td>
                    <td>
                        {{ number_format($product->price, 2) }}
                        @if($product->compare_price)
                        <small class="text-muted"><del>{{ number_format($product->compare_price, 2) }}</del></small>
                        @endif
                    </td>
                    <td>
                        @if($product->quantity <= 5)
                            <span class="badge badge-warning text-dark">Low Stock: {{ $product->quantity }}</span>
                            @else
                            <span class="badge badge-light border">{{ $product->quantity }}</span>
                            @endif
                    </td>
                    <td>
                        <span class="badge badge-{{ $product->status == 'active' ? 'success' : ($product->status == 'draft' ? 'info' : 'secondary') }}">
                            {{ ucfirst($product->status) }}
                        </span>
                    </td>
                    <td>
                        <div class="d-flex">
                            <a href="{{ route('dashboard.products.edit', $product->id) }}" class="btn btn-sm btn-outline-info mr-2">
                                <i class="fas fa-edit"></i>
                            </a>
                            {{-- يمكنك إضافة زر الحذف هنا بنفس طريقة الأقسام --}}
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center p-4 text-muted">No products found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer clearfix">
        {{ $products->withQueryString()->links() }}
    </div>
</div>

@endsection