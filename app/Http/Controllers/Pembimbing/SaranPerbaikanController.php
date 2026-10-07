<?php

namespace App\Http\Controllers\Pembimbing;

use App\Http\Controllers\Controller;
use App\Models\SaranPerbaikan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SaranPerbaikanController extends Controller
{
    /**
     * Menampilkan seluruh saran perbaikan dari siswa, bisa difilter
     * berdasarkan kelompok (Kelompok 1 / Kelompok 2) dan status.
     */
    public function index(Request $request): View
    {
        $saran = SaranPerbaikan::with(['user', 'reviewer'])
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
     * Mengubah status saran perbaikan (Menunggu Review / Disetujui / Perlu Revisi).
     * Catatan revisi wajib diisi apabila status diubah menjadi "Perlu Revisi".
     */
    public function updateStatus(Request $request, SaranPerbaikan $saran): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:menunggu_review,disetujui,perlu_revisi'],
            'catatan_revisi' => ['nullable', 'required_if:status,perlu_revisi', 'string'],
        ], [
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status yang dipilih tidak valid.',
            'catatan_revisi.required_if' => 'Catatan revisi wajib diisi apabila status "Perlu Revisi".',
        ]);

        // Kosongkan catatan lama kalau status bukan lagi "Perlu Revisi"
        if ($data['status'] !== 'perlu_revisi') {
            $data['catatan_revisi'] = null;
        }

        $saran->update([
            'status' => $data['status'],
            'catatan_revisi' => $data['catatan_revisi'] ?? null,
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
        ]);

        return redirect()
            ->route('pembimbing.saran.index')
            ->with('status', 'Status saran perbaikan berhasil diperbarui.');
    }
}