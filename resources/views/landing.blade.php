@extends('layouts.app')

@section('title', 'Cari Kost Nyaman')

@section('content')
<div class="py-5 bg-gradient-primary text-white text-center" style="border-radius: 0 0 50px 50px;">
    <div class="container py-5">
        <h1 class="display-4 fw-bold mb-3">{{ $tagline }}</h1>
        <p class="lead mb-4">Temukan ribuan pilihan kost di lokasi strategis dekat kampus dan perkantoran.</p>
        <div class="d-flex justify-content-center">
            <div class="bg-white p-2 rounded-pill shadow-lg d-flex align-items-center w-75">
                <i data-lucide="search" class="text-muted ms-3"></i>
                <input type="text" class="form-control border-0 shadow-none" placeholder="Cari lokasi atau nama kost...">
                <button class="btn btn-primary btn-rounded px-4">Cari</button>
            </div>
        </div>
    </div>
</div>

<section class="container my-5 pt-5">
    <div class="row g-4">
        @foreach($features as $f)
        <div class="col-md-4 text-center">
            <div class="p-4 rounded-4 bg-light shadow-sm h-100 border-bottom border-primary border-4">
                <div class="text-primary mb-3">
                    <i data-lucide="{{ $f['icon'] }}" size="40"></i>
                </div>
                <h5 class="fw-bold">{{ $f['title'] }}</h5>
                <p class="text-muted small">{{ $f['desc'] }}</p>
            </div>
        </div>
        @endforeach
    </div>
</section>

<section class="container my-5">
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <h2 class="fw-bold mb-0">Pilihan Kamar</h2>
            <p class="text-muted">Pilih tipe hunian sesuai budgetmu.</p>
        </div>
        <a href="#" class="btn btn-link text-primary fw-bold text-decoration-none">Lihat Semua <i data-lucide="arrow-right" size="18"></i></a>
    </div>

    <div class="row g-4">
        @foreach($rooms as $room)
        <div class="col-md-4">
            <div class="card overflow-hidden shadow-sm h-100">
                <div class="position-relative">
                    <img src="{{ $room['img'] }}" class="card-img-top" alt="Kamar" style="height: 200px; object-fit: cover;">
                    <span class="position-absolute top-0 end-0 m-3 badge {{ $room['status'] == 'Tersedia' ? 'bg-success' : 'bg-danger' }}">
                        {{ $room['status'] }}
                    </span>
                </div>
                <div class="card-body">
                    <h5 class="card-title fw-bold mb-1">{{ $room['tipe'] }}</h5>
                    <p class="text-primary fw-bold mb-3">Rp {{ $room['harga'] }} <span class="text-muted fw-normal small">/ bulan</span></p>
                    <div class="d-flex gap-3 text-muted mb-3">
                        <small><i data-lucide="maximize" size="14"></i> 3x4 m</small>
                        <small><i data-lucide="bath" size="14"></i> KM Dalam</small>
                    </div>
                    <button class="btn btn-outline-primary w-100 btn-rounded {{ $room['status'] == 'Penuh' ? 'disabled' : '' }}">
                        {{ $room['status'] == 'Tersedia' ? 'Pesan Sekarang' : 'Sudah Terisi' }}
                    </button>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</section>
@endsection