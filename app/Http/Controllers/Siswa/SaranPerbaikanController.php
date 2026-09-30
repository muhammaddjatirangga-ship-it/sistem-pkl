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
     * Menampilkan daftar seluruh saran perbaikan (logbook gabungan),
     * sesuai format sheet: No, PT, Fitur, Temuan/Issue, Saran Perbaikan.
     */
    public function index(Request $request): View
    {
        $saran = SaranPerbaikan::with('user')
            ->when($request->filled('cari'), function ($query) use ($request) {
                $keyword = $request->input('cari');

                $query->where(function ($q) use ($keyword) {
                    $q->where('pt', 'like', "%{$keyword}%")
                        ->orWhere('fitur', 'like', "%{$keyword}%")
                        ->orWhere('temuan', 'like', "%{$keyword}%")
                        ->orWhere('saran', 'like', "%{$keyword}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('siswa.saran.index', [
            'saran' => $saran,
            'cari' => $request->input('cari'),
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
            ->route('siswa.saran.index')
            ->with('status', 'Saran perbaikan berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit saran perbaikan.
     * Hanya pemilik data yang boleh mengedit.
     */
    public function edit(SaranPerbaikan $saran): View
    {
        abort_if($saran->user_id !== Auth::id(), 403, 'Kamu tidak memiliki akses untuk mengedit data ini.');

        return view('siswa.saran.edit', [
            'saran' => $saran,
        ]);
    }

    /**
     * Memperbarui saran perbaikan.
     * Hanya pemilik data yang boleh mengubah.
     */
    public function update(Request $request, SaranPerbaikan $saran): RedirectResponse
    {
        abort_if($saran->user_id !== Auth::id(), 403, 'Kamu tidak memiliki akses untuk mengubah data ini.');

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

        $saran->update($data);

        return redirect()
            ->route('siswa.saran.index')
            ->with('status', 'Saran perbaikan berhasil diperbarui.');
    }

    /**
     * Menghapus saran perbaikan.
     * Hanya pemilik data yang boleh menghapus.
     */
    public function destroy(SaranPerbaikan $saran): RedirectResponse
    {
        abort_if($saran->user_id !== Auth::id(), 403, 'Kamu tidak memiliki akses untuk menghapus data ini.');

        $saran->delete();

        return redirect()
            ->route('siswa.saran.index')
            ->with('status', 'Saran perbaikan berhasil dihapus.');
    }
}