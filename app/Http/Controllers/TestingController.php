<?php

namespace App\Http\Controllers;

use App\Models\Feature;
use App\Models\Modul;
use App\Models\SaranPerbaikan;
use App\Models\Testing;
use App\Models\TestingCompany;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class TestingController extends Controller
{
    /**
     * Memastikan laporan hanya dapat diakses
     * oleh Tester dari kelompok yang sama.
     */
    private function pastikanSatuKelompok(Testing $testing): void
    {
        abort_unless(
            $testing->user !== null &&
            $testing->user->kelompok === Auth::user()->kelompok,
            404
        );
    }

    /**
     * Bug / Request yang sudah disetujui PM dikunci dari Tester.
     */
    private function pastikanBelumDisetujui(Testing $testing): void
    {
        abort_if(
            $testing->approval_status === Testing::APPROVAL_APPROVED,
            403,
            'Bug / Request yang sudah disetujui tidak dapat diubah atau dihapus.'
        );
    }

    /**
     * Halaman gabungan Bug / Request dan Saran Perbaikan.
     */
    public function index(Request $request)
    {
        $kelompok = Auth::user()->kelompok;

        $jenis = $request->query('jenis', 'bug');

        if (! in_array($jenis, ['bug', 'saran'], true)) {
            $jenis = 'bug';
        }

        // Daftar PT dan jumlah laporan dari kelompok pengguna.
        $companies = TestingCompany::withCount([
            'testings' => function ($query) use ($kelompok) {
                $query->whereHas('user', function ($userQuery) use ($kelompok) {
                    $userQuery->where('kelompok', $kelompok);
                });
            },
        ])
            ->orderBy('nama_pt')
            ->get();

        $selectedCompany = null;
        $testings = collect();

        $perPage = (int) $request->query('show', 5);

        if (! in_array($perPage, [5, 10, 15, 25, 50, 100], true)) {
            $perPage = 5;
        }

        if ($jenis === 'bug' && $request->filled('company')) {
            $selectedCompany = TestingCompany::find($request->query('company'));

            if ($selectedCompany) {
                $testings = Testing::with([
                    'user',
                    'testingCompany',
                ])
                    ->withCount('comments')
                    ->where('testing_company_id', $selectedCompany->id)
                    ->whereHas('user', function ($query) use ($kelompok) {
                        $query->where('kelompok', $kelompok);
                    })
                    ->orderBy('id')
                    ->paginate($perPage)
                    ->withQueryString();
            }
        }

        // Data Saran Perbaikan dari kelompok pengguna.
        $cari = $request->input('cari', '');
        $statusFilter = $request->input('status', '');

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

        return view('testing.index', compact(
            'companies',
            'selectedCompany',
            'testings',
            'saran',
            'jenis',
            'perPage',
            'cari',
            'statusFilter'
        ));
    }

    /**
     * Form tambah Bug / Request.
     */
    public function create(Request $request)
    {
        $companies = TestingCompany::orderBy('nama_pt')->get();

        $selectedCompany = null;

        if ($request->filled('company')) {
            $selectedCompany = TestingCompany::find(
                $request->query('company')
            );
        }

        // Variabel ini digunakan oleh testing/create.blade.php.
        $selectedCompanyId = $selectedCompany?->id
            ?? $request->query('company');

        // Master modul sebagai saran pengisian dan daftar yang bisa dihapus.
        $moduls = Modul::orderBy('nama')->get();

        // Pilihan feature mengikuti master feature milik PM.
        $features = Feature::namaOptions();

        return view('testing.create', compact(
            'companies',
            'selectedCompany',
            'selectedCompanyId',
            'moduls',
            'features'
        ));
    }

    /**
     * Tambah master modul baru dari form Buat Bug / Request tester.
     */
    public function storeModul(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255', 'unique:moduls,nama'],
        ], [
            'nama.required' => 'Nama modul wajib diisi.',
            'nama.unique' => 'Modul dengan nama tersebut sudah ada.',
        ]);

        Modul::create($validated);

        return redirect()
            ->route('siswa.testing.create', array_filter([
                'company' => $request->input('company'),
            ]))
            ->with('success', 'Modul baru berhasil ditambahkan.');
    }

    /**
     * Hapus master modul dari form Buat Bug / Request tester.
     */
    public function destroyModul(Request $request, Modul $modul): RedirectResponse
    {
        $namaModul = $modul->nama;

        $modul->delete();

        return redirect()
            ->route('siswa.testing.create', array_filter([
                'company' => $request->input('company'),
            ]))
            ->with('success', 'Modul "'.$namaModul.'" berhasil dihapus.');
    }

    /**
     * Simpan Bug / Request baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'testing_company_id' => [
                'required',
                'exists:testing_companies,id',
            ],
            'modul' => ['required', 'string', 'max:255'],
            'feature' => ['required', 'string', 'max:255'],
            'laporan_testing' => ['required', 'string'],
            'level' => [
                'required',
                Rule::in([
                    'Level 1',
                    'Level 2',
                    'Level 3',
                    'Level 4',
                    'Level 5',
                ]),
            ],
            'priority' => [
                'required',
                Rule::in(['Low', 'Medium', 'High']),
            ],
            'bukti' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,webp,gif,mp4,webm,mov',
                'max:20480',
            ],
        ]);

        $buktiPath = null;

        if ($request->hasFile('bukti')) {
            $buktiPath = $request->file('bukti')
                ->store('bukti-testing', 'public');
        }

        $testing = Testing::create([
            'testing_company_id' => $validated['testing_company_id'],
            'user_id' => Auth::id(),
            'modul' => $validated['modul'],
            'feature' => $validated['feature'],
            'laporan_testing' => $validated['laporan_testing'],
            'level' => $validated['level'],
            'priority' => $validated['priority'],
            'bukti' => $buktiPath,

            // Dibuat otomatis oleh sistem, bukan dari input form.
            'tester_name' => Auth::user()->name,
            'date_found' => now()->toDateString(),
            'in_progress' => 'Ongoing',
        ]);

        return redirect()
            ->route('siswa.testing.index', [
                'jenis' => 'bug',
                'company' => $testing->testing_company_id,
            ])
            ->with('success', 'Bug / Request berhasil ditambahkan.');
    }

    /**
     * Detail Bug / Request.
     */
    public function show(Testing $testing)
    {
        $this->pastikanSatuKelompok($testing);

        $testing->load([
            'testingCompany',
            'user',
            'order',
        ]);

        return view('testing.show', compact('testing'));
    }

    /**
     * Form edit Bug / Request.
     */
    public function edit(Testing $testing)
    {
        $this->pastikanSatuKelompok($testing);
        $this->pastikanBelumDisetujui($testing);

        $companies = TestingCompany::orderBy('nama_pt')->get();

        // Pilihan feature mengikuti master feature milik PM,
        // ditambah feature lama agar tidak hilang saat edit.
        $features = Feature::namaOptions($testing->feature);

        return view('testing.edit', compact(
            'testing',
            'companies',
            'features'
        ));
    }

    /**
     * Perbarui Bug / Request.
     * Nama Tester dan tanggal temuan tidak diubah dari form.
     */
    public function update(Request $request, Testing $testing)
    {
        $this->pastikanSatuKelompok($testing);
        $this->pastikanBelumDisetujui($testing);

        $validated = $request->validate([
            'testing_company_id' => [
                'required',
                'exists:testing_companies,id',
            ],
            'modul' => ['required', 'string', 'max:255'],
            'feature' => ['required', 'string', 'max:255'],
            'laporan_testing' => ['required', 'string'],
            'level' => [
                'required',
                Rule::in([
                    'Level 1',
                    'Level 2',
                    'Level 3',
                    'Level 4',
                    'Level 5',
                ]),
            ],
            'priority' => [
                'required',
                Rule::in(['Low', 'Medium', 'High']),
            ],
            'bukti' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,webp,gif,mp4,webm,mov',
                'max:20480',
            ],
        ]);

        if ($request->hasFile('bukti')) {
            if ($testing->bukti) {
                Storage::disk('public')->delete($testing->bukti);
            }

            $validated['bukti'] = $request->file('bukti')
                ->store('bukti-testing', 'public');
        }

        // Jangan izinkan form Tester mengubah status progress.
        unset(
            $validated['tester_name'],
            $validated['date_found'],
            $validated['in_progress']
        );

        $testing->update($validated);

        return redirect()
            ->route('siswa.testing.index', [
                'jenis' => 'bug',
                'company' => $testing->testing_company_id,
            ])
            ->with('success', 'Bug / Request berhasil diperbarui.');
    }

    /**
     * Hapus perusahaan jika belum memiliki laporan.
     */
    public function destroyCompany(TestingCompany $company)
    {
        if ($company->testings()->exists()) {
            return redirect()
                ->route('siswa.testing.index', ['jenis' => 'bug'])
                ->with(
                    'error',
                    'PT tidak dapat dihapus karena masih memiliki laporan.'
                );
        }

        $company->delete();

        return redirect()
            ->route('siswa.testing.index', ['jenis' => 'bug'])
            ->with('success', 'PT berhasil dihapus.');
    }

    /**
     * Hapus Bug / Request.
     */
    public function destroy(Testing $testing)
    {
        $this->pastikanSatuKelompok($testing);
        $this->pastikanBelumDisetujui($testing);

        $companyId = $testing->testing_company_id;

        if ($testing->bukti) {
            Storage::disk('public')->delete($testing->bukti);
        }

        $testing->delete();

        return redirect()
            ->route('siswa.testing.index', [
                'jenis' => 'bug',
                'company' => $companyId,
            ])
            ->with('success', 'Bug / Request berhasil dihapus.');
    }

    /**
     * Tambah perusahaan.
     */
    public function storeCompany(Request $request)
    {
        $validated = $request->validate([
            'nama_pt' => ['required', 'string', 'max:255'],
            'singkatan' => [
                'required',
                'string',
                'max:20',
                'unique:testing_companies,singkatan',
            ],
        ]);

        TestingCompany::create($validated);

        return redirect()
            ->route('siswa.testing.index', ['jenis' => 'bug'])
            ->with('success', 'PT berhasil ditambahkan.');
    }

    /**
     * Perbarui perusahaan.
     */
    public function updateCompany(
        Request $request,
        TestingCompany $company
    ) {
        $validated = $request->validate([
            'nama_pt' => ['required', 'string', 'max:255'],
            'singkatan' => [
                'required',
                'string',
                'max:20',
                Rule::unique('testing_companies', 'singkatan')
                    ->ignore($company->id),
            ],
        ]);

        $company->update($validated);

        return redirect()
            ->route('siswa.testing.index', [
                'jenis' => 'bug',
                'company' => $company->id,
            ])
            ->with('success', 'Data PT berhasil diperbarui.');
    }
}
