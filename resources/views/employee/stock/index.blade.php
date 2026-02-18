@extends('layouts.stock.app') 

@section('title', 'Stock Management')

@section('content')
<div class="container-fluid py-4">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Stock Management Dashboard</h4>
    </div>

    {{-- Dashboard Stats --}}
    <div class="row">
        <div class="col-md-3">
            <div class="card text-white bg-primary shadow">
                <div class="card-body">
                    <i class="fas fa-box fa-2x float-end"></i>
                    <h6>Total Items</h6>
                    <h3>1,532</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
                <div class="card text-white bg-info shadow">
                    <div class="card-body">
                        <a href="{{ route('asset-types.index') }}" class="text-white text-decoration-none">
                            <i class="fas fa-tags fa-2x float-end"></i>
                            <h6>Asset Types</h6>
                            <h3>3</h3>
                        </a>
                    </div>
                </div>
            </div>

        <div class="col-md-3">
            <div class="card text-white bg-warning shadow">
                <div class="card-body">
                    <i class="fas fa-truck fa-2x float-end"></i>
                    <h6>Suppliers</h6>
                    <h3>12</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-danger shadow">
                <div class="card-body">
                    <i class="fas fa-exclamation-triangle fa-2x float-end"></i>
                    <h6>Low Stock</h6>
                    <h3>8</h3>
                </div>
            </div>
        </div>
    </div>

    {{-- Quick Links --}}
    <div class="row mt-4">
        <div class="col-md-2 mb-3">
            <a href="#" class="btn btn-outline-primary w-100">
                <i class="fas fa-plus"></i> Add New Item
            </a>
        </div>
        <div class="col-md-2 mb-3">
            <a href="#" class="btn btn-outline-success w-100">
                <i class="fas fa-clipboard-list"></i> Purchase Records
            </a>
        </div>
        <div class="col-md-2 mb-3">
            <a href="#" class="btn btn-outline-warning w-100">
                <i class="fas fa-layer-group"></i> Manage Racks
            </a>
        </div>
        <div class="col-md-2 mb-3">
            <a href="#" class="btn btn-outline-secondary w-100">
                <i class="fas fa-balance-scale"></i> Measurements
            </a>
        </div>
        <div class="col-md-2 mb-3">
            <a href="#" class="btn btn-outline-info w-100">
                <i class="fas fa-percent"></i> Tax Titles
            </a>
        </div>
        <div class="col-md-2 mb-3">
            <a href="#" class="btn btn-outline-dark w-100">
                <i class="fas fa-building"></i> Labs & Locations
            </a>
        </div>
    </div>

    {{-- Alerts Section --}}
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="alert alert-danger">
                <strong>⚠️ 8 items are below minimum stock level.</strong>
                <a href="#" class="float-end">View Now</a>
            </div>
        </div>
        <div class="col-md-6">
            <div class="alert alert-warning">
                <strong>📝 3 purchase requests pending approval.</strong>
                <a href="#" class="float-end">Review</a>
            </div>
        </div>
    </div>

    {{-- Recent Purchases --}}
    <!-- <div class="card mt-4">
        <div class="card-header">
            <h6 class="mb-0">Recent Purchase Records</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>PO Code</th>
                            <th>Supplier</th>
                            <th>Items</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead> -->
                    <!-- <tbody>
                        <tr>
                            <td>1</td>
                            <td>PO-2025-001</td>
                            <td>ABC Suppliers</td>
                            <td>5</td>
                            <td>₹25,000</td>
                            <td><span class="badge bg-success">Delivered</span></td>
                            <td>21-07-2025</td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>PO-2025-002</td>
                            <td>XYZ Traders</td>
                            <td>3</td>
                            <td>₹12,500</td>
                            <td><span class="badge bg-warning">Pending</span></td>
                            <td>20-07-2025</td>
                        </tr>
                         
                     </tbody>
                </table>
            </div>
            <div class="card-footer text-end">
                <a href="#" class="btn btn-sm btn-primary">View All Purchases</a>
            </div>
        </div>
    </div>

</div>
@endsection   -->