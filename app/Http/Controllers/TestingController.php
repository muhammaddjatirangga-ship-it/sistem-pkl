<?php

namespace App\Http\Controllers;

use App\Models\Testing;
use App\Models\TestingCompany;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TestingController extends Controller
{
    /**
     * Memastikan laporan hanya dapat diakses
     * oleh siswa dari kelompok yang sama.
     */
    private function pastikanSatuKelompok(Testing $testing): void
    {
        abort_unless(
            $testing->user !== null
            && $testing->user->kelompok === Auth::user()->kelompok,
            404
        );
    }

    public function index(Request $request)
    {
        $kelompok = Auth::user()->kelompok;

        // Jumlah laporan hanya dihitung dari kelompok yang sama.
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

        if ($request->filled('company')) {
            $selectedCompany = TestingCompany::find($request->company);

            if ($selectedCompany) {
                $testings = Testing::withCount('comments')
                    ->with(['user', 'testingCompany'])
                    ->where('testing_company_id', $selectedCompany->id)
                    ->whereHas('user', function ($query) use ($kelompok) {
                        $query->where('kelompok', $kelompok);
                    })
                    ->orderBy('id', 'asc')
                    ->get();
            }
        }

        return view(
            'testing.index',
            compact('companies', 'selectedCompany', 'testings')
        );
    }

    public function create(Request $request)
    {
        $companies = TestingCompany::orderBy('nama_pt')->get();

        $selectedCompanyId = $request->query('company');
        $selectedCompany = null;

        if ($selectedCompanyId) {
            $selectedCompany = TestingCompany::find($selectedCompanyId);
        }

        return view(
            'testing.create',
            compact(
                'companies',
                'selectedCompany',
                'selectedCompanyId'
            )
        );
    }

    /**
     * Siswa membuat laporan temuan atau saran.
     * Status awal selalu Ongoing dan ditentukan server.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'testing_company_id' => 'required|exists:testing_companies,id',
            'modul' => 'required|string|max:255',
            'feature' => 'required|string|max:255',
            'laporan_testing' => 'required|string',
            'level' => 'required|in:Low,Medium,High,Critical',
            'priority' => 'required|in:Low,Medium,High',
            'bukti' => 'nullable|file|mimes:jpg,jpeg,png,webp,mp4,mov,webm|max:20480',
        ]);

        if ($request->hasFile('bukti')) {
            $validated['bukti'] = $request->file('bukti')
                ->store('testing-bukti', 'public');
        }

        $user = Auth::user();

        // Data identitas laporan ditentukan server.
        $validated['user_id'] = $user->id;
        $validated['tester_name'] = $user->name;
        $validated['date_found'] = now()->toDateString();

        // Status tidak boleh ditentukan oleh siswa dari request.
        $validated['in_progress'] = 'Ongoing';

        Testing::create($validated);

        return redirect()
            ->route('siswa.testing.index', [
                'company' => $validated['testing_company_id'],
            ])
            ->with('success', 'Laporan berhasil ditambahkan.');
    }

    public function show(Testing $testing)
    {
        $this->pastikanSatuKelompok($testing);

        $testing->load([
            'testingCompany',
            'user',
            'comments.user',
        ]);

        return view('testing.show', compact('testing'));
    }

    public function edit(Testing $testing)
    {
        $this->pastikanSatuKelompok($testing);

        $companies = TestingCompany::orderBy('nama_pt')->get();

        return view('testing.edit', compact('testing', 'companies'));
    }

    /**
     * Siswa hanya boleh mengubah detail laporan,
     * level, priority, dan bukti.
     * Status serta identitas laporan tidak dapat diubah.
     */
    public function update(Request $request, Testing $testing)
    {
        $this->pastikanSatuKelompok($testing);

        $validated = $request->validate([
            'testing_company_id' => 'required|exists:testing_companies,id',
            'modul' => 'required|string|max:255',
            'feature' => 'required|string|max:255',
            'laporan_testing' => 'required|string',
            'level' => 'required|in:Low,Medium,High,Critical',
            'priority' => 'required|in:Low,Medium,High',
            'bukti' => 'nullable|file|mimes:jpg,jpeg,png,webp,mp4,mov,webm|max:20480',
        ]);

        if ($request->hasFile('bukti')) {
            $validated['bukti'] = $request->file('bukti')
                ->store('testing-bukti', 'public');
        }

        // Jangan mengambil in_progress dari request siswa.
        // Status yang sudah tersimpan tetap dipertahankan.
        $testing->update($validated);

        return redirect()
            ->route('siswa.testing.index', [
                'company' => $validated['testing_company_id'],
            ])
            ->with('success', 'Laporan berhasil diperbarui.');
    }

    public function destroyCompany(TestingCompany $company)
    {
        // PT tidak boleh dihapus jika masih memiliki laporan.
        $hasTestings = Testing::where(
            'testing_company_id',
            $company->id
        )->exists();

        if ($hasTestings) {
            return redirect()
                ->route('siswa.testing.index', [
                    'company' => $company->id,
                ])
                ->with(
                    'error',
                    'PT tidak bisa dihapus karena masih memiliki laporan testing.'
                );
        }

        $company->delete();

        return redirect()
            ->route('siswa.testing.index')
            ->with('success', 'PT berhasil dihapus.');
    }

    public function destroy(Testing $testing)
    {
        $this->pastikanSatuKelompok($testing);

        $companyId = $testing->testing_company_id;

        $testing->delete();

        return redirect()
            ->route('siswa.testing.index', [
                'company' => $companyId,
            ])
            ->with('success', 'Laporan berhasil dihapus.');
    }

    public function storeCompany(Request $request)
    {
        $validated = $request->validate([
            'nama_pt' => 'required|string|max:255',
            'singkatan' => 'required|string|max:20',
        ]);

        TestingCompany::create($validated);

        return redirect()
            ->route('siswa.testing.index')
            ->with('success', 'Perusahaan berhasil ditambahkan.');
    }

    public function updateCompany(
        Request $request,
        TestingCompany $company
    ) {
        $validated = $request->validate([
            'nama_pt' => 'required|string|max:255',
            'singkatan' => 'required|string|max:20',
        ]);

        $company->update($validated);

        return redirect()
            ->route('siswa.testing.index', [
                'company' => $company->id,
            ])
            ->with('success', 'Data perusahaan berhasil diperbarui.');
    }
}
