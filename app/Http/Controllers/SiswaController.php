<?php

namespace App\Http\Controllers;

use App\Models\InputAspirasi;
use App\Models\Kategori;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SiswaController extends Controller
{
    public function dashboard(): View
    {
        $nisn = $this->getSiswaNisn();

        $reports = $this->reportBuilder($nisn)->get()->map(fn (InputAspirasi $report) => $this->presentReport($report));

        return view('siswa.dashboard', [
            'summary' => [
                'total' => $reports->count(),
                'in_progress' => $reports->where('status_raw', 'proses')->count(),
                'completed' => $reports->where('status_raw', 'selesai')->count(),
            ],
            'reports' => $reports->take(5),
            'activeMenu' => 'dashboard',
        ]);
    }

    public function myReports(Request $request): View
    {
        $nisn = $this->getSiswaNisn();
        $search = trim((string) $request->query('q', ''));

        $query = $this->reportBuilder($nisn);

        if ($search !== '') {
            $query->where(function (Builder $builder) use ($search) {
                $builder->where('judul', 'like', '%' . $search . '%')
                    ->orWhere('keterangan', 'like', '%' . $search . '%')
                    ->orWhere('lokasi', 'like', '%' . $search . '%')
                    ->orWhereHas('kategori', function (Builder $kategoriQuery) use ($search) {
                        $kategoriQuery->where('nama_kategori', 'like', '%' . $search . '%');
                    });
            });
        }

        $reports = $query->paginate(7)->withQueryString();
        $reports->setCollection(
            $reports->getCollection()->map(fn (InputAspirasi $report) => $this->presentReport($report))
        );

        return view('siswa.reports.index', [
            'reports' => $reports,
            'search' => $search,
            'activeMenu' => 'reports',
        ]);
    }

    public function createReport(): View
    {
        $this->getSiswaNisn();

        return view('siswa.reports.create', [
            'categories' => Kategori::query()->orderBy('nama_kategori')->get(),
            'activeMenu' => 'new-report',
        ]);
    }

    public function storeReport(Request $request): RedirectResponse
    {
        $nisn = $this->getSiswaNisn();

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategoris,id',
            'lokasi' => 'required|string|max:255',
            'keterangan' => 'required|string|max:255',
            'bukti_foto' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:5120',
        ]);

        $fotoPath = null;
        if ($request->hasFile('bukti_foto')) {
            $fotoPath = $request->file('bukti_foto')->store('laporan', 'public');
        }

        $report = InputAspirasi::create([
            'judul' => $validated['judul'],
            'nisn' => $nisn,
            'kategori_id' => $validated['kategori_id'],
            'lokasi' => $validated['lokasi'],
            'keterangan' => $validated['keterangan'],
            'bukti_foto' => $fotoPath,
        ]);

        return redirect()
            ->route('siswa.reports.show', $report->id)
            ->with('success', 'Laporan berhasil dikirim.');
    }

    public function showReport(int $reportId): View
    {
        $nisn = $this->getSiswaNisn();

        $report = $this->reportBuilder($nisn)->where('id', $reportId)->firstOrFail();
        $report = $this->presentReport($report);

        return view('siswa.reports.show', [
            'report' => $report,
            'activeMenu' => 'reports',
        ]);
    }

    public function editReport(int $reportId): View
    {
        $nisn = $this->getSiswaNisn();
        $report = $this->reportBuilder($nisn)->where('id', $reportId)->firstOrFail();

        return view('siswa.reports.edit', [
            'report' => $report,
            'categories' => Kategori::query()->orderBy('nama_kategori')->get(),
            'activeMenu' => 'reports',
        ]);
    }

    public function updateReport(Request $request, int $reportId): RedirectResponse
    {
        $nisn = $this->getSiswaNisn();
        $report = $this->reportBuilder($nisn)->where('id', $reportId)->firstOrFail();

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategoris,id',
            'lokasi' => 'required|string|max:255',
            'keterangan' => 'required|string|max:255',
            'bukti_foto' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:5120',
        ]);

        $fotoPath = $report->bukti_foto;
        if ($request->hasFile('bukti_foto')) {
            if ($report->bukti_foto) {
                Storage::disk('public')->delete($report->bukti_foto);
            }
            $fotoPath = $request->file('bukti_foto')->store('laporan', 'public');
        }

        $report->update([
            'judul' => $validated['judul'],
            'kategori_id' => $validated['kategori_id'],
            'lokasi' => $validated['lokasi'],
            'keterangan' => $validated['keterangan'],
            'bukti_foto' => $fotoPath,
        ]);

        return redirect()
            ->route('siswa.reports.index')
            ->with('success', 'Laporan berhasil diperbarui.');
    }

    public function destroyReport(int $reportId): RedirectResponse
    {
        $nisn = $this->getSiswaNisn();
        $report = $this->reportBuilder($nisn)->where('id', $reportId)->firstOrFail();

        if ($report->bukti_foto) {
            Storage::disk('public')->delete($report->bukti_foto);
        }

        $report->delete();

        return redirect()
            ->route('siswa.reports.index')
            ->with('success', 'Laporan berhasil dihapus.');
    }

    private function getSiswaNisn(): int
    {
        $user = Auth::user();

        if (!$user || $user->role !== 'siswa' || !$user->siswa) {
            abort(403, 'Halaman ini hanya untuk siswa.');
        }

        return (int) $user->siswa->nisn;
    }

    private function reportBuilder(int $nisn): Builder
    {
        return InputAspirasi::query()
            ->with(['kategori', 'aspirasi'])
            ->where('nisn', $nisn)
            ->latest();
    }

    private function presentReport(InputAspirasi $report): InputAspirasi
    {
        $statusRaw = $report->aspirasi->status ?? 'menunggu';

        $badge = match ($statusRaw) {
            'proses' => ['label' => 'On Progress', 'class' => 'primary'],
            'selesai' => ['label' => 'Fixed', 'class' => 'success'],
            default => ['label' => 'Pending', 'class' => 'warning'],
        };

        $report->status_raw = $statusRaw;
        $report->status_label = $badge['label'];
        $report->status_class = $badge['class'];
        $report->feedback_text = $report->aspirasi->feedback ?? 'Laporan Anda sedang menunggu tindak lanjut admin.';

        return $report;
    }
}
