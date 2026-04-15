@extends('admin.layouts.app', [
    'title' => 'Aspiration Management',
    'activeMenu' => 'aspirations',
    'adminUser' => $adminUser,
])

@section('content')
    <div class="mb-4">
        <h1 class="fw-bold mb-1">Student Aspirations</h1>
        <p class="text-secondary mb-0">Manage and respond to student feedback and requests in real-time.</p>
    </div>

    <div class="d-flex flex-wrap gap-4 mb-3">
        <div><span class="fw-semibold text-primary">All Aspirations</span> <span class="badge text-bg-primary-subtle">{{ $tabs['all'] }}</span></div>
        <div>Pending <span class="text-secondary ms-1">{{ $tabs['menunggu'] }}</span></div>
        <div>On Progress <span class="text-secondary ms-1">{{ $tabs['proses'] }}</span></div>
        <div>Fixed <span class="text-secondary ms-1">{{ $tabs['selesai'] }}</span></div>
    </div>

    <form method="GET" class="card border-0 shadow-sm mb-3">
        <div class="card-body row g-3">
            <div class="col-md-3">
                <label class="form-label small text-secondary fw-semibold">Search</label>
                <input type="text" name="q" class="form-control" value="{{ $filters['search'] }}" placeholder="Cari judul/lokasi...">
            </div>
            <div class="col-md-3">
                <label class="form-label small text-secondary fw-semibold">Status</label>
                <select name="status" class="form-select">
                    <option value="">All Status</option>
                    <option value="menunggu" @selected($filters['status'] === 'menunggu')>Pending</option>
                    <option value="proses" @selected($filters['status'] === 'proses')>On Progress</option>
                    <option value="selesai" @selected($filters['status'] === 'selesai')>Fixed</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small text-secondary fw-semibold">Student Name</label>
                <input type="text" name="student" class="form-control" value="{{ $filters['student'] }}" placeholder="Cari student...">
            </div>
            <div class="col-md-3">
                <label class="form-label small text-secondary fw-semibold">Category</label>
                <input type="text" name="kategori" class="form-control" value="{{ $filters['kategori'] }}" placeholder="Cari kategori...">
            </div>
            <div class="col-12 d-flex justify-content-end gap-2">
                <a href="{{ route('admin.aspirations.index') }}" class="btn btn-outline-secondary">Reset</a>
                <button class="btn btn-primary">Filter</button>
            </div>
        </div>
    </form>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr class="text-secondary">
                        <th class="ps-4">NO</th>
                        <th>DATE</th>
                        <th>STUDENT NAME</th>
                        <th>TITLE</th>
                        <th>CATEGORY</th>
                        <th>STATUS PENYELESAIAN</th>
                        <th>ACTION / HISTORY</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reports as $index => $report)
                        <tr>
                            <td class="ps-4">{{ $reports->firstItem() + $index }}</td>
                            <td>{{ $report->created_at->format('M d, Y') }}</td>
                            <td>{{ $report->siswa?->user?->name ?? '-' }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($report->judul ?: $report->keterangan, 30) }}</td>
                            <td><span class="badge text-bg-light">{{ strtoupper($report->kategori?->nama_kategori ?? '-') }}</span></td>
                            <td><span class="badge text-bg-{{ $report->status_class }}">{{ $report->status_label }}</span></td>
                            <td>
                                <a href="{{ route('admin.aspirations.show', $report->id) }}" class="btn btn-sm btn-primary">
                                    <i class="bi bi-eye me-1"></i> View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-secondary">Belum ada aspirasi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-body d-flex justify-content-between align-items-center">
            <small class="text-secondary">
                Showing {{ $reports->firstItem() ?? 0 }} to {{ $reports->lastItem() ?? 0 }} of {{ $reports->total() }} entries
            </small>
            <div>{{ $reports->links('pagination::bootstrap-5') }}</div>
        </div>
    </div>
@endsection
