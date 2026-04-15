@extends('siswa.layouts.app', ['title' => 'Dashboard'])

@section('content')
    <div class="mb-4">
        <h2 class="fw-bold mb-1">Dashboard Overview</h2>
        <p class="text-secondary mb-0">Welcome back! Berikut status terbaru laporan fasilitas Anda.</p>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-secondary mb-2">Total Reports</p>
                    <h2 class="fw-bold">{{ $summary['total'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-secondary mb-2">In Progress</p>
                    <h2 class="fw-bold">{{ $summary['in_progress'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-secondary mb-2">Completed</p>
                    <h2 class="fw-bold">{{ $summary['completed'] }}</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h4 class="mb-0 fw-bold">Recent Reports</h4>
                <a href="{{ route('siswa.reports.index') }}" class="text-decoration-none">View All</a>
            </div>

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr class="text-secondary">
                            <th>NO</th>
                            <th>JUDUL</th>
                            <th>ISI LAPORAN</th>
                            <th>KATEGORI</th>
                            <th>STATUS</th>
                            <th>ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($reports as $index => $report)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $report->judul ?: \Illuminate\Support\Str::limit($report->keterangan, 24) }}</td>
                                <td>{{ \Illuminate\Support\Str::limit($report->keterangan, 35) }}</td>
                                <td>{{ $report->kategori?->nama_kategori ?? '-' }}</td>
                                <td>
                                    <span class="badge text-bg-{{ $report->status_class }}">{{ $report->status_label }}</span>
                                </td>
                                <td>
                                    <a href="{{ route('siswa.reports.show', $report->id) }}" class="btn btn-sm btn-outline-secondary">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-secondary py-4">Belum ada laporan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
