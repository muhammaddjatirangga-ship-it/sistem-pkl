<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\SaranPerbaikan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SaranPerbaikanController extends Controller
{
    /**
     * Saran yang sudah disetujui pembimbing dikunci dari Tester.
     */
    private function pastikanBelumDisetujui(SaranPerbaikan $saran): void
    {
        abort_if(
            $saran->status === 'disetujui',
            403,
            'Saran perbaikan yang sudah disetujui tidak dapat diubah atau dihapus.'
        );
    }

    /**
     * Menampilkan saran perbaikan berdasarkan kelompok siswa.
     * Halaman utama sekarang menggunakan halaman gabungan Bug / Request.
     */
    public function index(Request $request): View
    {
        $kelompok = Auth::user()->kelompok;

        $cari = $request->input('cari', '');
        $statusFilter = $request->input('status', '');

        $perPage = (int) $request->input('show', 5);

        if (! in_array($perPage, [5, 10, 15, 25, 50, 100], true)) {
            $perPage = 5;
        }

        $saran = SaranPerbaikan::with([
            'user',
            'catatanPembimbing.pembimbing',
        ])
            ->whereHas('user', function ($query) use ($kelompok) {
                $query->where('kelompok', $kelompok);
            })
            ->when($cari !== '', function ($query) use ($cari) {
                $query->where(function ($q) use ($cari) {
                    $q->where('pt', 'like', "%{$cari}%")
                        ->orWhere('fitur', 'like', "%{$cari}%")
                        ->orWhere('temuan', 'like', "%{$cari}%")
                        ->orWhere('saran', 'like', "%{$cari}%");
                });
            })
            ->when($statusFilter !== '', function ($query) use ($statusFilter) {
                $query->where('status', $statusFilter);
            })
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        return view('siswa.saran.index', [
            'saran' => $saran,
            'perPage' => $perPage,
            'cari' => $cari,
            'statusFilter' => $statusFilter,
        ]);
    }

    /**
     * Menampilkan form tambah saran perbaikan.
     */
    public function create(): View
    {
        return view('siswa.saran.create');
    }

    /**
     * Menyimpan saran perbaikan baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'pt' => ['required', 'string', 'max:100'],
            'fitur' => ['required', 'string', 'max:150'],
            'temuan' => ['required', 'string'],
            'saran' => ['required', 'string'],
        ], [
            'pt.required' => 'Nama PT / sistem wajib diisi.',
            'fitur.required' => 'Fitur yang diuji wajib diisi.',
            'temuan.required' => 'Temuan / issue wajib diisi.',
            'saran.required' => 'Saran perbaikan wajib diisi.',
        ]);

        $data['user_id'] = Auth::id();

        SaranPerbaikan::create($data);

        return redirect()
            ->route('siswa.testing.index', ['jenis' => 'saran'])
            ->with('success', 'Saran perbaikan berhasil disimpan.');
    }

    /**
     * Menampilkan form edit saran perbaikan.
     */
    public function edit(SaranPerbaikan $saran): View
    {
        abort_if(
            ! $saran->user ||
                $saran->user->kelompok !== Auth::user()->kelompok,
            403,
            'Kamu tidak memiliki akses untuk mengedit data ini.'
        );

        $this->pastikanBelumDisetujui($saran);

        return view('siswa.saran.edit', [
            'saran' => $saran,
        ]);
    }

    /**
     * Memperbarui saran perbaikan.
     */
    public function update(
        Request $request,
        SaranPerbaikan $saran
    ): RedirectResponse {
        abort_if(
            ! $saran->user ||
                $saran->user->kelompok !== Auth::user()->kelompok,
            403,
            'Kamu tidak memiliki akses untuk mengubah data ini.'
        );

        $this->pastikanBelumDisetujui($saran);

        $data = $request->validate([
            'pt' => ['required', 'string', 'max:100'],
            'fitur' => ['required', 'string', 'max:150'],
            'temuan' => ['required', 'string'],
            'saran' => ['required', 'string'],
        ], [
            'pt.required' => 'Nama PT / sistem wajib diisi.',
            'fitur.required' => 'Fitur yang diuji wajib diisi.',
            'temuan.required' => 'Temuan / issue wajib diisi.',
            'saran.required' => 'Saran perbaikan wajib diisi.',
        ]);

        // Jika sebelumnya diminta revisi, ajukan kembali untuk ditinjau.
        if ($saran->status === 'perlu_revisi') {
            $data['status'] = 'menunggu_review';
        }

        $saran->fill($data);

        if (! $saran->isDirty()) {
            return back();
        }

        $saran->save();

        return redirect()
            ->route('siswa.testing.index', ['jenis' => 'saran'])
            ->with('success', 'Saran perbaikan berhasil diperbarui.');
    }

    /**
     * Menghapus saran perbaikan.
     */
    public function destroy(SaranPerbaikan $saran): RedirectResponse
    {
        abort_if(
            ! $saran->user ||
                $saran->user->kelompok !== Auth::user()->kelompok,
            403,
            'Kamu tidak memiliki akses untuk menghapus data ini.'
        );

        $this->pastikanBelumDisetujui($saran);

        $saran->delete();

        return redirect()
            ->route('siswa.testing.index', ['jenis' => 'saran'])
            ->with('success', 'Saran perbaikan berhasil dihapus.');
    }
}
