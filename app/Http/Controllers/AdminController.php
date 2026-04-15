<?php

namespace App\Http\Controllers;

use App\Models\Aspirasi;
use App\Models\InputAspirasi;
use App\Models\Kategori;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        $adminUser = $this->getAdminUser();

        $reports = InputAspirasi::query()->with(['kategori', 'siswa.user', 'aspirasi'])->latest()->get();
        $presented = $reports->map(fn (InputAspirasi $report) => $this->presentReport($report));

        return view('admin.dashboard', [
            'activeMenu' => 'dashboard',
            'summary' => [
                'total' => $presented->count(),
                'pending' => $presented->where('status_raw', 'menunggu')->count(),
                'progress' => $presented->where('status_raw', 'proses')->count(),
                'fixed' => $presented->where('status_raw', 'selesai')->count(),
            ],
            'reports' => $presented->take(5),
            'adminUser' => $adminUser,
        ]);
    }

    public function aspirations(Request $request): View
    {
        $adminUser = $this->getAdminUser();
        $search = trim((string) $request->query('q', ''));
        $status = trim((string) $request->query('status', ''));
        $kategori = trim((string) $request->query('kategori', ''));
        $student = trim((string) $request->query('student', ''));

        $query = InputAspirasi::query()->with(['kategori', 'siswa.user', 'aspirasi'])->latest();

        if ($search !== '') {
            $query->where(function (Builder $builder) use ($search) {
                $builder->where('judul', 'like', '%' . $search . '%')
                    ->orWhere('keterangan', 'like', '%' . $search . '%')
                    ->orWhere('lokasi', 'like', '%' . $search . '%');
            });
        }

        if ($kategori !== '') {
            $query->whereHas('kategori', function (Builder $builder) use ($kategori) {
                $builder->where('nama_kategori', 'like', '%' . $kategori . '%');
            });
        }

        if ($student !== '') {
            $query->whereHas('siswa.user', function (Builder $builder) use ($student) {
                $builder->where('name', 'like', '%' . $student . '%');
            });
        }

        if (in_array($status, ['menunggu', 'proses', 'selesai'], true)) {
            $query->whereHas('aspirasi', function (Builder $builder) use ($status) {
                $builder->where('status', $status);
            });
        }

        $reports = $query->paginate(10)->withQueryString();
        $reports->setCollection($reports->getCollection()->map(fn (InputAspirasi $report) => $this->presentReport($report)));

        $all = InputAspirasi::query()->with('aspirasi')->get()->map(fn (InputAspirasi $report) => $this->presentReport($report));

        return view('admin.aspirations.index', [
            'activeMenu' => 'aspirations',
            'adminUser' => $adminUser,
            'reports' => $reports,
            'filters' => compact('search', 'status', 'kategori', 'student'),
            'tabs' => [
                'all' => $all->count(),
                'menunggu' => $all->where('status_raw', 'menunggu')->count(),
                'proses' => $all->where('status_raw', 'proses')->count(),
                'selesai' => $all->where('status_raw', 'selesai')->count(),
            ],
        ]);
    }

    public function showAspiration(int $reportId): View
    {
        $adminUser = $this->getAdminUser();
        $report = InputAspirasi::query()->with(['kategori', 'siswa.user', 'aspirasi'])->findOrFail($reportId);
        $report = $this->presentReport($report);

        return view('admin.aspirations.show', [
            'activeMenu' => 'aspirations',
            'adminUser' => $adminUser,
            'report' => $report,
            'categories' => Kategori::query()->orderBy('nama_kategori')->get(),
        ]);
    }

    public function updateAspiration(Request $request, int $reportId): RedirectResponse
    {
        $adminUser = $this->getAdminUser();
        $report = InputAspirasi::query()->findOrFail($reportId);

        $validated = $request->validate([
            'status' => 'required|in:menunggu,proses,selesai',
            'feedback' => 'nullable|string|max:255',
            'kategori_id' => 'nullable|exists:kategoris,id',
        ]);

        $npsn = optional($adminUser->admin)->npsn;
        if (!$npsn) {
            return back()->withErrors(['account' => 'Data admin tidak memiliki NPSN.']);
        }

        Aspirasi::updateOrCreate(
            ['input_aspirasi_id' => $report->id],
            [
                'npsn' => $npsn,
                'status' => $validated['status'],
                'kategori_id' => $validated['kategori_id'] ?? $report->kategori_id,
                'feedback' => $validated['feedback'] ?? null,
            ]
        );

        return redirect()->route('admin.aspirations.show', $report->id)->with('success', 'Status aspirasi berhasil diperbarui.');
    }

    public function categories(Request $request): View
    {
        $adminUser = $this->getAdminUser();
        $search = trim((string) $request->query('q', ''));

        $query = Kategori::query()->latest();
        if ($search !== '') {
            $query->where('nama_kategori', 'like', '%' . $search . '%');
        }

        return view('admin.categories.index', [
            'activeMenu' => 'categories',
            'adminUser' => $adminUser,
            'categories' => $query->paginate(8)->withQueryString(),
            'search' => $search,
        ]);
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $this->getAdminUser();

        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:255|unique:kategoris,nama_kategori',
        ]);

        Kategori::create([
            'nama_kategori' => $validated['nama_kategori'],
            // Tetap isi kolom agar kompatibel dengan skema tabel saat ini.
            'deskripsi' => '-',
        ]);

        return back()->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function destroyCategory(int $kategoriId): RedirectResponse
    {
        $this->getAdminUser();

        $kategori = Kategori::query()->findOrFail($kategoriId);
        $kategori->delete();

        return back()->with('success', 'Kategori berhasil dihapus.');
    }

    public function students(Request $request): View
    {
        $adminUser = $this->getAdminUser();
        $search = trim((string) $request->query('q', ''));

        $query = Siswa::query()->with('user')->latest();
        if ($search !== '') {
            $query->where('nisn', 'like', '%' . $search . '%')
                ->orWhere('kelas', 'like', '%' . $search . '%')
                ->orWhereHas('user', function (Builder $builder) use ($search) {
                    $builder->where('name', 'like', '%' . $search . '%');
                });
        }

        return view('admin.students.index', [
            'activeMenu' => 'students',
            'adminUser' => $adminUser,
            'students' => $query->paginate(8)->withQueryString(),
            'search' => $search,
        ]);
    }

    public function storeStudent(Request $request): RedirectResponse
    {
        $this->getAdminUser();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'nisn' => 'required|digits_between:5,20|unique:siswas,nisn',
            'kelas' => 'required|string|max:50',
            'password' => 'required|string|min:6',
        ]);

        DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'role' => 'siswa',
                'password' => Hash::make($validated['password']),
            ]);

            Siswa::create([
                'user_id' => $user->id,
                'nisn' => $validated['nisn'],
                'kelas' => $validated['kelas'],
            ]);
        });

        return back()->with('success', 'Siswa berhasil ditambahkan.');
    }

    public function updateStudent(Request $request, int $siswaId): RedirectResponse
    {
        $this->getAdminUser();
        $siswa = Siswa::query()->with('user')->findOrFail($siswaId);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $siswa->user_id,
            'nisn' => 'required|digits_between:5,20|unique:siswas,nisn,' . $siswa->id,
            'kelas' => 'required|string|max:50',
        ]);

        DB::transaction(function () use ($siswa, $validated) {
            $siswa->user->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
            ]);

            $siswa->update([
                'nisn' => $validated['nisn'],
                'kelas' => $validated['kelas'],
            ]);
        });

        return back()->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroyStudent(int $siswaId): RedirectResponse
    {
        $this->getAdminUser();

        $siswa = Siswa::query()->findOrFail($siswaId);
        $siswa->delete();

        return back()->with('success', 'Data siswa berhasil dihapus.');
    }

    private function getAdminUser(): User
    {
        $user = Auth::user();

        if (!$user || $user->role !== 'admin') {
            abort(403, 'Halaman ini hanya untuk admin.');
        }

        return $user;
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
        $report->feedback_text = $report->aspirasi->feedback ?? 'Belum ada umpan balik admin.';

        return $report;
    }
}
