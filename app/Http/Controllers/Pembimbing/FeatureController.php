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
    private const PER_PAGE_OPTIONS = [5, 10, 25, 50];

    /**
     * Daftar master feature (view list) beserta pencarian dan paginasi.
     */
    public function index(Request $request): View
    {
        $cari = trim((string) $request->input('cari', ''));
        $show = (string) $request->input('show', '10');

        $perPage = $this->resolvePerPage($show);

        $query = Feature::query()
            ->withCount('orders')
            ->when($cari !== '', function ($builder) use ($cari) {
                $builder->where('nama', 'like', "%{$cari}%");
            })
            ->orderBy('urutan')
            ->orderBy('id');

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

    private function resolvePerPage(string $show): int
    {
        if (in_array($show, array_map('strval', self::PER_PAGE_OPTIONS), true)) {
            return (int) $show;
        }

        return 10;
    }
}
