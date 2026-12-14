@extends('layouts.app')

@section('title', 'Dashboard Operator 1')

@section('nav-menu')
    <li class="nav-item">
        <a class="nav-link active fw-semibold text-nipro" href="{{ route('operator1.dashboard') }}">
            <i class="bi bi-speedometer2 me-1"></i> Dashboard Blister
        </a>
    </li>
@endsection

@section('content')
    <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
        <span class="badge bg-nipro align-self-start mb-2">STATION 1 &bull; BLISTER INSERT</span>
        <h4 class="fw-bold text-nipro mb-1">Selamat Datang, {{ Auth::user()->name }}</h4>
        <p class="text-muted mb-0">
            Halaman kerja <strong>Operator 1 (Blistering)</strong> siap digunakan untuk pencatatan batch produksi blister dan detail produk NG (Not Good).
        </p>
    </div>
@endsection