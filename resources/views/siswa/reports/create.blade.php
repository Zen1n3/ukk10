@extends('siswa.layouts.app', ['title' => 'New Report'])

@section('content')
    <div class="mb-4">
        <h2 class="fw-bold mb-1">Buat Laporan Baru</h2>
        <p class="text-secondary mb-0">Silakan isi formulir di bawah ini untuk melaporkan kerusakan fasilitas.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4 p-md-5">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('siswa.reports.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="judul" class="form-label fw-semibold">Judul Laporan</label>
                        <input type="text" id="judul" name="judul" class="form-control" value="{{ old('judul') }}" placeholder="Contoh: AC Ruang Guru Rusak" required>
                    </div>
                    <div class="col-md-6">
                        <label for="kategori_id" class="form-label fw-semibold">Kategori</label>
                        <select id="kategori_id" name="kategori_id" class="form-select" required>
                            <option value="">Pilih Kategori</option>
                            @foreach ($categories as $kategori)
                                <option value="{{ $kategori->id }}" @selected(old('kategori_id') == $kategori->id)>
                                    {{ $kategori->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="lokasi" class="form-label fw-semibold">Lokasi</label>
                        <input type="text" id="lokasi" name="lokasi" class="form-control" value="{{ old('lokasi') }}" placeholder="Contoh: Lab Komputer B" required>
                    </div>
                    <div class="col-12">
                        <label for="keterangan" class="form-label fw-semibold">Isi Laporan</label>
                        <textarea id="keterangan" name="keterangan" rows="6" class="form-control" placeholder="Deskripsikan kerusakan secara detail..." required>{{ old('keterangan') }}</textarea>
                    </div>
                    <div class="col-12">
                        <label for="bukti_foto" class="form-label fw-semibold">Bukti Foto (Opsional)</label>
                        <input type="file" id="bukti_foto" name="bukti_foto" class="form-control" accept=".jpg,.jpeg,.png,.gif">
                        <small class="text-secondary">Maksimal 5MB (JPG, PNG, GIF).</small>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('siswa.reports.index') }}" class="btn btn-outline-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-send-fill me-1"></i> Kirim Laporan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
