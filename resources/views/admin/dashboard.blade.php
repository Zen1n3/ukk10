@extends('admin.layouts.app', [
    'title' => 'Dashboard Admin',
    'activeMenu' => 'dashboard',
    'adminUser' => $adminUser,
])

@section('content')
    <div class="mb-4">
        <h1 class="fw-bold mb-1">Dashboard Overview</h1>
        <p class="text-secondary mb-0">Monitoring the pulse of student aspirations and reports.</p>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-secondary mb-2">Total Reports</p>
                    <h2 class="fw-bold mb-0">{{ number_format($summary['total']) }}</h2>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-secondary mb-2">Pending</p>
                    <h2 class="fw-bold mb-0">{{ number_format($summary['pending']) }}</h2>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-secondary mb-2">On Progress</p>
                    <h2 class="fw-bold mb-0">{{ number_format($summary['progress']) }}</h2>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-secondary mb-2">Fixed</p>
                    <h2 class="fw-bold mb-0">{{ number_format($summary['fixed']) }}</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h4 class="fw-bold mb-0">Aspiration Overview</h4>
                <a href="{{ route('admin.aspirations.index') }}" class="text-decoration-none">List Aspirasi Keseluruhan</a>
            </div>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr class="text-secondary">
                            <th>NO</th>
                            <th>DATE</th>
                            <th>STUDENT NAME</th>
                            <th>TITLE</th>
                            <th>CATEGORY</th>
                            <th>STATUS PENYELESAIAN</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($reports as $index => $report)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $report->created_at->format('M d, Y') }}</td>
                                <td>{{ $report->siswa?->user?->name ?? '-' }}</td>
                                <td>{{ $report->judul ?: \Illuminate\Support\Str::limit($report->keterangan, 35) }}</td>
                                <td><span class="badge text-bg-light">{{ strtoupper($report->kategori?->nama_kategori ?? '-') }}</span></td>
                                <td><span class="badge text-bg-{{ $report->status_class }}">{{ $report->status_label }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-secondary">Belum ada data laporan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
