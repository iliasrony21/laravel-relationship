@extends('layouts.admin')

@section('title', 'Admin Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="row g-3">
    <h1 class="text-center fw-700">All Relationship Practice here</h1>
    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Users</h5>
                <p class="card-text fs-4 fw-bold">1,245</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Orders</h5>
                <p class="card-text fs-4 fw-bold">532</p>
            </div>
        </div>
    </div>
</div>
@endsection
