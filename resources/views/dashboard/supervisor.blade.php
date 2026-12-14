@extends('layouts.app')

@section('title', 'Dashboard Supervisor')

@section('nav-menu')
    <li class="nav-item">
        <a class="nav-link active fw-semibold text-nipro" href="{{ route('supervisor.dashboard') }}">
            <i class="bi bi-graph-up-arrow me-1"></i> Monitoring &amp; Traceability
        </a>
    </li>
@endsection

@section('content')
    <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
        <span class="badge bg-nipro align-self-start mb-2">SUPERVISOR &bull; DEPT. 4</span>
        <h4 class="fw-bold text-nipro mb-1">Selamat Datang, {{ Auth::user()->name }}</h4>
        <p class="text-muted mb-0">
            Halaman kerja <strong>Supervisor</strong> siap digunakan untuk pemantauan hasil produksi, pelacakan nomor batch/box, dan arsip laporan.
        </p>
    </div>
@endsection