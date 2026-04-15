@extends('siswa.layouts.app', ['title' => 'Detail Report'])

@php
    $step = match($report->status_raw) {
        'selesai' => 4,
        'proses' => 3,
        default => 2,
    };
@endphp

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4 p-md-5">
            <h2 class="fw-bold">{{ $report->judul ?: \Illuminate\Support\Str::limit($report->keterangan, 45) }}</h2>
            <p class="text-secondary fs-5">{{ $report->keterangan }}</p>

            <div class="row g-4 mb-4">
                <div class="col-md-4">
                    <small class="text-secondary text-uppercase fw-semibold">Tanggal</small>
                    <h4 class="mt-1">{{ $report->created_at->translatedFormat('d F Y') }}</h4>
                </div>
                <div class="col-md-4">
                    <small class="text-secondary text-uppercase fw-semibold">Kategori</small>
                    <h4 class="mt-1">{{ $report->kategori?->nama_kategori ?? '-' }}</h4>
                </div>
                <div class="col-md-4">
                    <small class="text-secondary text-uppercase fw-semibold">Lokasi</small>
                    <h4 class="mt-1">{{ $report->lokasi }}</h4>
                </div>
            </div>

            <small class="text-secondary text-uppercase fw-semibold">Progress Perbaikan</small>
            <div class="mt-3">
                <div class="progress" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $step * 25 }}">
                    <div class="progress-bar" style="width: {{ $step * 25 }}%"></div>
                </div>
                <div class="d-flex justify-content-between mt-2 small">
                    <span class="{{ $step >= 1 ? 'fw-semibold text-primary' : 'text-secondary' }}">Diterima</span>
                    <span class="{{ $step >= 2 ? 'fw-semibold text-primary' : 'text-secondary' }}">Dicek</span>
                    <span class="{{ $step >= 3 ? 'fw-semibold text-primary' : 'text-secondary' }}">Dikerjakan</span>
                    <span class="{{ $step >= 4 ? 'fw-semibold text-primary' : 'text-secondary' }}">Selesai</span>
                </div>
            </div>

            <hr class="my-4">
            <div class="d-flex align-items-center justify-content-between">
                <h6 class="mb-0 text-uppercase text-secondary fw-semibold">Status Saat Ini</h6>
                <span class="badge text-bg-{{ $report->status_class }} px-3 py-2">{{ $report->status_label }}</span>
            </div>

            <hr class="my-4">
            <h6 class="text-uppercase text-secondary fw-semibold">Umpan Balik Admin</h6>
            <div class="alert alert-primary mb-0">
                <em>{{ $report->feedback_text }}</em>
            </div>

            @if ($report->bukti_foto)
                <div class="mt-4">
                    <img src="{{ asset('storage/' . $report->bukti_foto) }}" alt="Bukti foto laporan" class="img-fluid rounded border">
                </div>
            @endif
        </div>
        <div class="card-footer bg-white p-4 text-center">
            <a href="{{ route('siswa.reports.index') }}" class="btn btn-outline-secondary px-4">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>
@endsection
