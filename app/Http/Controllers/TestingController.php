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

        // Jumlah laporan testing hanya dari kelompok siswa yang login.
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

    public function store(Request $request)
    {
        $validated = $request->validate([
            'testing_company_id' => 'required|exists:testing_companies,id',
            'modul' => 'required|string|max:255',
            'feature' => 'required|string|max:255',
            'laporan_testing' => 'required|string',
            'severity' => 'required|in:Low,Medium,High,Critical',
            'priority' => 'required|in:Low,Medium,High',
            'in_progress' => 'required|in:Open,In Progress,Fixed,Closed',
            'bukti' => 'nullable|file|mimes:jpg,jpeg,png,webp,mp4,mov,webm|max:20480',
            'tester_name' => 'required|string|max:255',
            'date_found' => 'required|date',
        ]);

        if ($request->hasFile('bukti')) {
            $validated['bukti'] = $request->file('bukti')
                ->store('testing-bukti', 'public');
        }

        // Pemilik laporan mengikuti akun yang sedang login.
        $validated['user_id'] = Auth::id();

        Testing::create($validated);

        return redirect()
            ->route('siswa.testing.index', [
                'company' => $validated['testing_company_id'],
            ])
            ->with('success', 'Laporan testing berhasil ditambahkan.');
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

    public function update(Request $request, Testing $testing)
    {
        $this->pastikanSatuKelompok($testing);

        $validated = $request->validate([
            'testing_company_id' => 'required|exists:testing_companies,id',
            'modul' => 'required|string|max:255',
            'feature' => 'required|string|max:255',
            'laporan_testing' => 'required|string',
            'severity' => 'required|in:Low,Medium,High,Critical',
            'priority' => 'required|in:Low,Medium,High',
            'bukti' => 'nullable|file|mimes:jpg,jpeg,png,webp,mp4,mov,webm|max:20480',
            'tester_name' => 'required|string|max:255',
            'date_found' => 'required|date',
        ]);

        if ($request->hasFile('bukti')) {
            $validated['bukti'] = $request->file('bukti')
                ->store('testing-bukti', 'public');
        }

        $testing->update($validated);

        return redirect()
            ->route('siswa.testing.index', [
                'company' => $validated['testing_company_id'],
            ])
            ->with('success', 'Laporan testing berhasil diperbarui.');
    }

    public function destroyCompany(TestingCompany $company)
    {
        // Perusahaan merupakan data bersama.
        // Jangan hapus jika masih ada laporan dari kelompok mana pun.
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
            ->with('success', 'Laporan testing berhasil dihapus.');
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
