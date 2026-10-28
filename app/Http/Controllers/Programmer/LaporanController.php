<?php

namespace App\Http\Controllers\Programmer;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LaporanController extends Controller
{
    /**
     * Laporan harian siswa (read-only) dan laporan harian milik programmer sendiri.
     *
     * Filter meniru halaman Laporan Harian siswa: show, bulan, dan search.
     */
    public function index(Request $request): View
    {
        $query = Laporan::query()
            ->with('user')
            ->whereHas('user', function ($userQuery) {
                $userQuery->where('role', 'siswa')
                    ->orWhere(function ($programmerQuery) {
                        $programmerQuery->where('role', 'programmer')
                            ->whereKey(Auth::id());
                    });
            });

        // Search: judul, kegiatan, atau nama siswa (sama seperti siswa).
        $search = (string) $request->input(
            'search',
            $request->input('cari', '')
        );

        if ($search !== '') {
            $query->where(function ($subQuery) use ($search) {
                $subQuery->where('judul', 'like', "%{$search}%")
                    ->orWhere('kegiatan', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        // Filter bulan (angka 1-12).
        if (is_numeric($request->bulan)) {
            $query->whereMonth('tanggal', (int) $request->bulan);
        }

        $perPage = (int) $request->get('show', 10);

        if (! in_array($perPage, [5, 10, 15, 25, 50, 100], true)) {
            $perPage = 10;
        }

        return view('programmer.laporan.index', [
            'laporans' => $query
                ->latest('tanggal')
                ->latest('id')
                ->paginate($perPage)
                ->withQueryString(),
            'perPage' => $perPage,
            'search' => $search,
            'bulanFilter' => $request->input('bulan', ''),
        ]);
    }

    public function create(): View
    {
        return view('programmer.laporan.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'judul' => ['required', 'string', 'max:255'],
            'kegiatan' => ['required', 'string'],
        ]);

        $validated['user_id'] = Auth::id();

        Laporan::create($validated);

        return redirect()
            ->route('programmer.laporan.index')
            ->with('success', 'Laporan berhasil dibuat.');
    }

    public function show(Laporan $laporan): View
    {
        $this->ensureLaporanTerlihat($laporan);

        $laporan->load(['user', 'catatanPembimbing.pembimbing']);

        return view('programmer.laporan.show', [
            'laporan' => $laporan,
            'semuaCatatan' => $laporan->catatanPembimbing
                ->sortByDesc('updated_at')
                ->values(),
        ]);
    }

    public function edit(Laporan $laporan): View
    {
        $this->ensureLaporanMilikSendiri($laporan);

        return view('programmer.laporan.edit', [
            'laporan' => $laporan,
        ]);
    }

    public function update(Request $request, Laporan $laporan): RedirectResponse
    {
        $this->ensureLaporanMilikSendiri($laporan);

        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'judul' => ['required', 'string', 'max:255'],
            'kegiatan' => ['required', 'string'],
        ]);

        $laporan->update($validated);

        return redirect()
            ->route('programmer.laporan.index')
            ->with('success', 'Laporan berhasil diperbarui.');
    }

    public function destroy(Laporan $laporan): RedirectResponse
    {
        $this->ensureLaporanMilikSendiri($laporan);

        $laporan->delete();

        return redirect()
            ->route('programmer.laporan.index')
            ->with('success', 'Laporan berhasil dihapus.');
    }

    /**
     * Detail laporan boleh dilihat untuk laporan siswa dan laporan milik programmer sendiri.
     */
    private function ensureLaporanTerlihat(Laporan $laporan): void
    {
        $pemilik = $laporan->user;

        $bolehDilihat = $pemilik !== null && (
            $pemilik->role === 'siswa' || $pemilik->id === Auth::id()
        );

        abort_unless($bolehDilihat, 403);
    }

    /**
     * Edit dan hapus hanya berlaku untuk laporan milik programmer yang sedang login.
     */
    private function ensureLaporanMilikSendiri(Laporan $laporan): void
    {
        abort_unless($laporan->user_id === Auth::id(), 403);
    }
}
