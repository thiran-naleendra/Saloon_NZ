@extends('layouts.admin', ['title' => 'Dashboard'])

@section('content')
<style>
    .dash-card{
        border: 1px solid rgba(0,0,0,.08);
        border-radius: 18px;
        background: #fff;
        padding: 18px;
        box-shadow: 0 10px 26px rgba(0,0,0,.06);
        transition: transform .15s ease, box-shadow .15s ease, border-color .15s ease;
        height: 100%;
    }
    .dash-card:hover{
        transform: translateY(-2px);
        box-shadow: 0 16px 34px rgba(0,0,0,.10);
        border-color: rgba(0,0,0,.14);
    }
    .dash-icon{
        width: 46px;
        height: 46px;
        border-radius: 14px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: rgba(0,0,0,.06);
        font-size: 20px;
    }
    .dash-sub{
        font-size: 12px;
        color: #6c757d;
    }
</style>

<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h5 fw-semibold mb-1">Dashboard</h1>
        <div class="dash-sub">Manage your salon content</div>
    </div>

    <form method="POST" action="{{ route('admin.logout') }}">
        @csrf
        <button class="btn btn-outline-danger btn-sm" type="submit">Logout</button>
    </form>
</div>

<div class="row g-3">

    <!-- Services -->
    <div class="col-12 col-md-6 col-lg-3">
        <a href="{{ route('admin.services.index') }}" class="text-decoration-none text-dark">
            <div class="dash-card">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="dash-icon">✂️</div>
                    <span class="badge text-bg-light">Manage</span>
                </div>
                <div class="fw-bold">Services</div>
                <div class="dash-sub mb-3">Add / edit service list & prices</div>
                <span class="btn btn-dark btn-sm rounded-pill px-3">Open</span>
            </div>
        </a>
    </div>

    <!-- Products -->
    <div class="col-12 col-md-6 col-lg-3">
        <a href="{{ route('admin.products.index') }}" class="text-decoration-none text-dark">
            <div class="dash-card">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="dash-icon">🧴</div>
                    <span class="badge text-bg-light">Manage</span>
                </div>
                <div class="fw-bold">Products</div>
                <div class="dash-sub mb-3">Upload product images & pricing</div>
                <span class="btn btn-dark btn-sm rounded-pill px-3">Open</span>
            </div>
        </a>
    </div>

    <!-- Gallery -->
    <div class="col-12 col-md-6 col-lg-3">
        <a href="{{ route('admin.gallery.index') }}" class="text-decoration-none text-dark">
            <div class="dash-card">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="dash-icon">🖼️</div>
                    <span class="badge text-bg-light">Manage</span>
                </div>
                <div class="fw-bold">Gallery</div>
                <div class="dash-sub mb-3">Add photos for your website</div>
                <span class="btn btn-dark btn-sm rounded-pill px-3">Open</span>
            </div>
        </a>
    </div>

    <!-- Bookings -->
    <div class="col-12 col-md-6 col-lg-3">
        <a href="{{ route('admin.bookings.index') }}" class="text-decoration-none text-dark">
            <div class="dash-card">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="dash-icon">📅</div>
                    <span class="badge text-bg-light">Manage</span>
                </div>
                <div class="fw-bold">Bookings</div>
                <div class="dash-sub mb-3">View requests & update status</div>
                <span class="btn btn-dark btn-sm rounded-pill px-3">Open</span>
            </div>
        </a>
    </div>

</div>
@endsection
