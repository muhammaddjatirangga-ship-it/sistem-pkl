<?php

namespace App\Http\Controllers\Pembimbing;

use App\Http\Controllers\Controller;
use App\Models\Feature;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FeatureController extends Controller
{
    /**
     * Pilihan jumlah data per halaman.
     */
    private const PER_PAGE_OPTIONS = [10, 25, 50];

    /**
     * Daftar master feature (view list) beserta pencarian dan paginasi.
     */
    public function index(Request $request): View
    {
        $cari = trim((string) $request->input('cari', ''));
        $show = (string) $request->input('show', '10');

        $perPage = $this->resolvePerPage($show, $request);

        $query = Feature::query()
            ->withCount('orders')
            ->when($cari !== '', function ($builder) use ($cari) {
                $builder->where('nama', 'like', "%{$cari}%");
            })
            ->orderBy('urutan')
            ->orderBy('id');

        if ($perPage === 'all') {
            $perPage = max(1, (clone $query)->count());
        }

        $features = $query->paginate($perPage)->withQueryString();

        return view('pembimbing.features.index', [
            'features' => $features,
            'cari' => $cari,
            'show' => $show,
            'perPage' => $perPage,
            'perPageOptions' => self::PER_PAGE_OPTIONS,
        ]);
    }

    /**
     * Simpan data feature baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255', 'unique:features,nama'],
        ], [
            'nama.required' => 'Nama feature wajib diisi.',
            'nama.unique' => 'Feature dengan nama tersebut sudah ada.',
        ]);

        Feature::create([
            ...$validated,
            'urutan' => (int) Feature::max('urutan') + 1,
        ]);

        return back()->with('success', 'Feature baru berhasil ditambahkan.');
    }

    /**
     * Perbarui data feature. Nama baru ikut dipakai pada order terkait.
     */
    public function update(Request $request, Feature $feature): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => [
                'required',
                'string',
                'max:255',
                Rule::unique('features', 'nama')->ignore($feature->id),
            ],
        ], [
            'nama.required' => 'Nama feature wajib diisi.',
            'nama.unique' => 'Feature dengan nama tersebut sudah ada.',
        ]);

        $namaLama = $feature->nama;
        $namaBaru = $validated['nama'];

        $feature->fill($validated);

        if (! $feature->isDirty()) {
            return back();
        }

        DB::transaction(function () use ($feature, $namaLama, $namaBaru) {
            if ($namaLama !== $namaBaru) {
                // Pakai nama lama sebagai kunci: nama feature sudah di-fill nilai baru.
                Order::where('feature', $namaLama)->update(['feature' => $namaBaru]);
            }

            $feature->save();
        });

        return back()->with('success', 'Feature berhasil diperbarui.');
    }

    /**
     * Hapus data feature.
     */
    public function destroy(Feature $feature): RedirectResponse
    {
        $feature->delete();

        return back()->with('success', 'Feature berhasil dihapus.');
    }

    /**
     * Halaman cetak daftar feature.
     */
    public function print(Request $request): View
    {
        $cari = trim((string) $request->input('cari', ''));

        $features = Feature::query()
            ->withCount('orders')
            ->when($cari !== '', function ($builder) use ($cari) {
                $builder->where('nama', 'like', "%{$cari}%");
            })
            ->orderBy('urutan')
            ->orderBy('id')
            ->get();

        return view('pembimbing.features.print', [
            'features' => $features,
            'cari' => $cari,
        ]);
    }

    private function resolvePerPage(string $show, Request $request): int|string
    {
        if ($show === 'all') {
            return 'all';
        }

        if ($show === 'other') {
            return max(1, min(500, $request->integer('jumlah', 10)));
        }

        if (in_array($show, array_map('strval', self::PER_PAGE_OPTIONS), true)) {
            return (int) $show;
        }

        return 10;
    }
}
