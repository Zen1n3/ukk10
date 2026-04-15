@extends('siswa.layouts.app', ['title' => 'My Reports'])

@section('content')
    <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Riwayat Laporan Saya</h2>
            <p class="text-secondary mb-0">Lihat dan kelola status laporan fasilitas sekolah Anda.</p>
        </div>
        <form method="GET" action="{{ route('siswa.reports.index') }}" class="w-100" style="max-width: 360px;">
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
                <input type="text" class="form-control" name="q" value="{{ $search }}" placeholder="Cari laporan...">
            </div>
        </form>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr class="text-secondary">
                        <th class="ps-4">NO</th>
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
                            <td class="ps-4">{{ $reports->firstItem() + $index }}</td>
                            <td>{{ $report->judul ?: \Illuminate\Support\Str::limit($report->keterangan, 24) }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($report->keterangan, 45) }}</td>
                            <td>{{ $report->kategori?->nama_kategori ?? '-' }}</td>
                            <td><span class="badge text-bg-{{ $report->status_class }}">{{ $report->status_label }}</span></td>
                            <td>
                                <a href="{{ route('siswa.reports.show', $report->id) }}" class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('siswa.reports.edit', $report->id) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('siswa.reports.destroy', $report->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin hapus laporan ini?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-secondary">Belum ada laporan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-body d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
            <small class="text-secondary">
                Showing {{ $reports->firstItem() ?? 0 }}-{{ $reports->lastItem() ?? 0 }} of {{ $reports->total() }} reports
            </small>
            <div>{{ $reports->links('pagination::bootstrap-5') }}</div>
        </div>
    </div>
@endsection
