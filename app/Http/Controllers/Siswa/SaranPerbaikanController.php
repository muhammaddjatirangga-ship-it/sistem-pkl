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
     * Menampilkan saran perbaikan berdasarkan kelompok siswa.
     */
    public function index(Request $request): View
    {
        $saran = SaranPerbaikan::with(['user', 'catatanPembimbing.pembimbing'])
            ->whereHas('user', function ($q) {
                $q->where('kelompok', Auth::user()->kelompok);
            })
            ->when($request->filled('cari'), function ($query) use ($request) {
                $keyword = $request->input('cari');

                $query->where(function ($q) use ($keyword) {
                    $q->where('pt', 'like', "%{$keyword}%")
                        ->orWhere('fitur', 'like', "%{$keyword}%")
                        ->orWhere('temuan', 'like', "%{$keyword}%")
                        ->orWhere('saran', 'like', "%{$keyword}%");
                });
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->input('status'));
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('siswa.saran.index', [
            'saran' => $saran,
            'cari' => $request->input('cari'),
            'statusFilter' => $request->input('status'),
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

        // Simpan siapa yang membuat saran
        $data['user_id'] = Auth::id();

        SaranPerbaikan::create($data);

        return redirect()
            ->route('siswa.saran.index')
            ->with('status', 'Saran perbaikan berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit saran perbaikan.
     */
    public function edit(SaranPerbaikan $saran): View
    {
        // Hanya boleh edit data dari kelompok yang sama
        abort_if(
            !$saran->user ||
            $saran->user->kelompok !== Auth::user()->kelompok,
            403,
            'Kamu tidak memiliki akses untuk mengedit data ini.'
        );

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
        // Hanya boleh mengubah data dari kelompok yang sama
        abort_if(
            !$saran->user ||
            $saran->user->kelompok !== Auth::user()->kelompok,
            403,
            'Kamu tidak memiliki akses untuk mengubah data ini.'
        );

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

        // (Opsional) Setelah siswa memperbaiki saran yang diminta revisi,
        // kembalikan ke "Menunggu Review" supaya pembimbing me-review ulang.
        if ($saran->status === 'perlu_revisi') {
            $data['status'] = 'menunggu_review';
        }

        $saran->update($data);

        return redirect()
            ->route('siswa.saran.index')
            ->with('status', 'Saran perbaikan berhasil diperbarui.');
    }

    /**
     * Menghapus saran perbaikan.
     */
    public function destroy(SaranPerbaikan $saran): RedirectResponse
    {
        // Hanya boleh menghapus data dari kelompok yang sama
        abort_if(
            !$saran->user ||
            $saran->user->kelompok !== Auth::user()->kelompok,
            403,
            'Kamu tidak memiliki akses untuk menghapus data ini.'
        );

        $saran->delete();

        return redirect()
            ->route('siswa.saran.index')
            ->with('status', 'Saran perbaikan berhasil dihapus.');
    }
}