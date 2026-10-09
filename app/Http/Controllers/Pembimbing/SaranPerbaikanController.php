<?php

namespace App\Http\Controllers\Pembimbing;

use App\Http\Controllers\Controller;
use App\Models\CatatanSaran;
use App\Models\SaranPerbaikan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SaranPerbaikanController extends Controller
{
    /**
     * Menampilkan seluruh saran perbaikan dari siswa.
     * Semua akun pembimbing punya akses yang sama (melihat semua saran).
     */
    public function index(Request $request): View
    {
        $saran = SaranPerbaikan::with(['user', 'reviewer', 'catatanPembimbing.pembimbing'])
            ->when($request->filled('kelompok'), function ($query) use ($request) {
                $kelompok = $request->input('kelompok');

                $query->whereHas('user', function ($q) use ($kelompok) {
                    $q->where('kelompok', $kelompok);
                });
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->input('status'));
            })
            ->when($request->filled('cari'), function ($query) use ($request) {
                $keyword = $request->input('cari');

                $query->where(function ($q) use ($keyword) {
                    $q->where('pt', 'like', "%{$keyword}%")
                        ->orWhere('fitur', 'like', "%{$keyword}%")
                        ->orWhere('temuan', 'like', "%{$keyword}%")
                        ->orWhereHas('user', function ($q2) use ($keyword) {
                            $q2->where('name', 'like', "%{$keyword}%");
                        });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('pembimbing.saran.index', [
            'saran' => $saran,
            'cari' => $request->input('cari'),
            'kelompokFilter' => $request->input('kelompok'),
            'statusFilter' => $request->input('status'),
        ]);
    }

    /**
     * Mengubah status saran dan/atau menambahkan catatan pertama pembimbing.
     *
     * - Status "Perlu Revisi" WAJIB disertai catatan dari pembimbing yang
     *   mengubahnya (kecuali pembimbing itu sudah punya catatan sebelumnya).
     * - Catatan boleh diisi (opsional) untuk status lainnya.
     */
    public function updateStatus(Request $request, SaranPerbaikan $saran): RedirectResponse
    {
        $sudahPunyaCatatan = $saran->catatanPembimbing()
            ->where('pembimbing_id', Auth::id())
            ->exists();

        $data = $request->validate([
            'status' => ['required', 'in:menunggu_review,disetujui,perlu_revisi'],
            'catatan_baru' => [
                'nullable',
                'string',
                'max:2000',
                // Wajib hanya ketika status BERUBAH menjadi "Perlu Revisi"
                Rule::requiredIf(fn () => $request->input('status') === 'perlu_revisi'
                    && $saran->status !== 'perlu_revisi'
                    && ! $sudahPunyaCatatan),
            ],
        ], [
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status yang dipilih tidak valid.',
            'catatan_baru.required' => 'Catatan revisi wajib diisi apabila status "Perlu Revisi".',
            'catatan_baru.max' => 'Catatan maksimal 2000 karakter.',
        ]);

        $catatanBaru = trim((string) ($data['catatan_baru'] ?? ''));
        $statusBerubah = $data['status'] !== $saran->status;

        // Tidak ada yang berubah dan tidak ada catatan baru
        if (! $statusBerubah && $catatanBaru === '') {
            return back()->with('status', 'Tidak ada perubahan yang disimpan.');
        }

        if ($statusBerubah) {
            $saran->status = $data['status'];
        }

        $saran->reviewed_by = Auth::id();
        $saran->reviewed_at = now();
        $saran->save();

        if ($catatanBaru !== '') {
            // updateOrCreate: setiap pembimbing hanya boleh punya 1 catatan per saran
            CatatanSaran::updateOrCreate(
                [
                    'saran_perbaikan_id' => $saran->id,
                    'pembimbing_id' => Auth::id(),
                ],
                ['catatan' => $catatanBaru]
            );
        }

        $pesan = match (true) {
            $statusBerubah && $catatanBaru !== '' => 'Status dan catatan berhasil disimpan.',
            $statusBerubah => 'Status saran perbaikan berhasil diperbarui.',
            default => 'Catatan berhasil ditambahkan.',
        };

        $redirect = back()->with('status', $pesan);

        // Kalau cuma menambah catatan, modal dibuka lagi supaya langsung terlihat
        if (! $statusBerubah) {
            $redirect->with('reopen_modal', $saran->id);
        }

        return $redirect;
    }

    /**
     * Memperbarui catatan MILIK PEMBIMBING YANG SEDANG LOGIN.
     * Catatan pembimbing lain tidak bisa disentuh karena yang dicari
     * selalu berdasarkan pembimbing_id = pembimbing yang login.
     */
    public function updateCatatan(Request $request, SaranPerbaikan $saran): RedirectResponse
    {
        $data = $request->validate([
            'catatan_edit' => ['required', 'string', 'max:2000'],
        ], [
            'catatan_edit.required' => 'Catatan tidak boleh kosong.',
            'catatan_edit.max' => 'Catatan maksimal 2000 karakter.',
        ]);

        $catatan = CatatanSaran::where('saran_perbaikan_id', $saran->id)
            ->where('pembimbing_id', Auth::id())
            ->first();

        if (! $catatan) {
            return back()
                ->with('error', 'Catatan Anda tidak ditemukan.')
                ->with('reopen_modal', $saran->id);
        }

        $catatan->update(['catatan' => trim($data['catatan_edit'])]);

        return back()
            ->with('status', 'Catatan berhasil diperbarui.')
            ->with('reopen_modal', $saran->id);
    }

    /**
     * Menghapus catatan MILIK PEMBIMBING YANG SEDANG LOGIN.
     */
    public function deleteCatatan(SaranPerbaikan $saran): RedirectResponse
    {
        $catatan = CatatanSaran::where('saran_perbaikan_id', $saran->id)
            ->where('pembimbing_id', Auth::id())
            ->first();

        if (! $catatan) {
            return back()
                ->with('error', 'Catatan Anda tidak ditemukan.')
                ->with('reopen_modal', $saran->id);
        }

        $catatan->delete();

        return back()
            ->with('status', 'Catatan Anda berhasil dihapus.')
            ->with('reopen_modal', $saran->id);
    }
}