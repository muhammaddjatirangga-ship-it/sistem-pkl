<?php

namespace App\Http\Controllers\Pembimbing;

use App\Http\Controllers\Controller;
use App\Models\Modul;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ModulController extends Controller
{
    /**
     * Tambah master modul baru dari halaman laporan testing / buat order.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255', 'unique:moduls,nama'],
        ], [
            'nama.required' => 'Nama modul wajib diisi.',
            'nama.unique' => 'Modul dengan nama tersebut sudah ada.',
        ]);

        Modul::create($validated);

        return back()->with('success', 'Modul baru berhasil ditambahkan.');
    }

    /**
     * Hapus master modul dari halaman buat order.
     */
    public function destroy(Modul $modul): RedirectResponse
    {
        $namaModul = $modul->nama;

        $modul->delete();

        return back()->with('success', 'Modul "'.$namaModul.'" berhasil dihapus.');
    }
}
