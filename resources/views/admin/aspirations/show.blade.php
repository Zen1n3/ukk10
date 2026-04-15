@extends('admin.layouts.app', [
    'title' => 'Detail Aspirasi',
    'activeMenu' => 'aspirations',
    'adminUser' => $adminUser,
])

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
                    <h5 class="mt-1">{{ $report->created_at->translatedFormat('d F Y') }}</h5>
                </div>
                <div class="col-md-4">
                    <small class="text-secondary text-uppercase fw-semibold">Kategori</small>
                    <h5 class="mt-1">{{ $report->kategori?->nama_kategori ?? '-' }}</h5>
                </div>
                <div class="col-md-4">
                    <small class="text-secondary text-uppercase fw-semibold">Lokasi</small>
                    <h5 class="mt-1">{{ $report->lokasi }}</h5>
                </div>
            </div>

            <small class="text-secondary text-uppercase fw-semibold">Progress Perbaikan</small>
            <div class="mt-3">
                <div class="progress" role="progressbar" aria-valuenow="{{ $step * 25 }}" aria-valuemin="0" aria-valuemax="100">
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
            <div class="border rounded p-3 p-md-4 bg-primary-subtle">
                <h6 class="text-primary-emphasis fw-bold mb-3"><i class="bi bi-shield-lock me-1"></i> Kontrol Admin</h6>
                <form method="POST" action="{{ route('admin.aspirations.update', $report->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label small text-uppercase text-secondary fw-semibold">Update Status</label>
                        <select class="form-select" name="status" required>
                            <option value="menunggu" @selected($report->status_raw === 'menunggu')>Pending</option>
                            <option value="proses" @selected($report->status_raw === 'proses')>On Progress</option>
                            <option value="selesai" @selected($report->status_raw === 'selesai')>Fixed</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small text-uppercase text-secondary fw-semibold">Kategori</label>
                        <select class="form-select" name="kategori_id">
                            @foreach ($categories as $kategori)
                                <option value="{{ $kategori->id }}" @selected(($report->aspirasi?->kategori_id ?? $report->kategori_id) == $kategori->id)>
                                    {{ $kategori->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small text-uppercase text-secondary fw-semibold">Berikan Umpan Balik</label>
                        <textarea class="form-control" name="feedback" rows="3" placeholder="Tulis feedback untuk siswa...">{{ old('feedback', $report->aspirasi?->feedback) }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-floppy-fill me-1"></i> Simpan Perubahan
                    </button>
                </form>
            </div>

            <hr class="my-4">
            <h6 class="text-uppercase text-secondary fw-semibold">Preview Umpan Balik Publik</h6>
            <div class="alert alert-primary">
                <em>{{ $report->feedback_text }}</em>
            </div>

            @if ($report->bukti_foto)
                <img src="{{ asset('storage/' . $report->bukti_foto) }}" class="img-fluid rounded border" alt="Bukti foto laporan">
            @endif
        </div>
        <div class="card-footer bg-white text-center p-4">
            <a href="{{ route('admin.aspirations.index') }}" class="btn btn-outline-secondary px-4">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>
@endsection
