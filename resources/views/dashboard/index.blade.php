@extends('layouts.dashboard')

@section('title', 'Dashboard Overview')

@section('breadcrumb')
@parent
<li class="breadcrumb-item active">Overview</li>
@endsection

@section('content')
<div class="container-fluid">

    <div class="row">
        @if(Auth::user()->isAdmin())
        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>${{ number_format($stats['total_sales'], 2) }}</h3>
                    <p>Total Sales (Paid)</p>
                </div>
                <div class="icon">
                    <i class="fas fa-chart-line"></i>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ $stats['vendors_count'] }}</h3>
                    <p>Total Vendors (Stores)</p>
                </div>
                <div class="icon">
                    <i class="fas fa-store"></i>
                </div>
            </div>
        </div>
        @else
        <div class="col-lg-4 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>${{ number_format($stats['my_sales'], 2) }}</h3>
                    <p>My Sales</p>
                </div>
                <div class="icon">
                    <i class="fas fa-wallet"></i>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>{{ $stats['pending_orders'] }}</h3>
                    <p>Pending Orders</p>
                </div>
                <div class="icon">
                    <i class="fas fa-clock"></i>
                </div>
            </div>
        </div>
        @endif

        <div class="col-lg-{{ Auth::user()->isAdmin() ? '3' : '4' }} col-6">
            <div class="small-box bg-primary">
                <div class="inner">
                    <h3>{{ Auth::user()->isAdmin() ? $stats['products_count'] : $stats['my_products'] }}</h3>
                    <p>{{ Auth::user()->isAdmin() ? 'Global Products' : 'My Products' }}</p>
                </div>
                <div class="icon">
                    <i class="fas fa-box"></i>
                </div>
                <a href="{{ route('dashboard.products.index') }}" class="small-box-footer">View List <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card card-outline card-dark">
                <div class="card-header border-transparent">
                    <h3 class="card-title">
                        <i class="fas fa-shopping-cart mr-2"></i> Latest Orders
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table m-0 table-hover table-striped">
                            <thead>
                                <tr>
                                    <th>Order No.</th>
                                    <th>Customer</th>
                                    <th>Status</th>
                                    <th>Payment</th>
                                    <th>Total</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($stats['recent_orders'] as $order)
                                <tr>
                                    <td>
                                        <a href="#"><strong>#{{ $order->number }}</strong></a>
                                    </td>
                                    <td>{{ $order->user->name ?? 'Guest' }}</td>
                                    <td>
                                        <span class="badge badge-{{ 
                                            $order->status == 'completed' ? 'success' : 
                                            ($order->status == 'pending' ? 'warning' : 'info') 
                                        }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $order->payment_status == 'paid' ? 'success' : 'danger' }}">
                                            {{ strtoupper($order->payment_status) }}
                                        </span>
                                    </td>
                                    <td>${{ number_format($order->total, 2) }}</td>
                                    <td>{{ $order->created_at->diffForHumans() }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center p-4">No recent orders found.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer clearfix">
                    <a href="{{route('dashboard.orders.index')}}" class="btn btn-sm btn-secondary float-right">View All Orders</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection