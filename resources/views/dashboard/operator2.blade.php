@extends('layouts.app')

@section('title', 'Dashboard Operator 2')

@section('nav-menu')
    <li class="nav-item">
        <a class="nav-link active fw-semibold text-nipro" href="{{ route('operator2.dashboard') }}">
            <i class="bi bi-box-seam me-1"></i> Dashboard Packing
        </a>
    </li>
@endsection

@section('content')
    <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
        <span class="badge bg-nipro align-self-start mb-2">STATION 2 &bull; PACKING &amp; LABELING</span>
        <h4 class="fw-bold text-nipro mb-1">Selamat Datang, {{ Auth::user()->name }}</h4>
        <p class="text-muted mb-0">
            Halaman kerja <strong>Operator 2 (Packing)</strong> siap digunakan untuk validasi isi box dan pencetakan label kardus.
        </p>
    </div>
@endsection