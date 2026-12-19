<?php

namespace App\Http\Controllers\Pembimbing;

use App\Http\Controllers\Controller;
use App\Models\Testing;
use App\Models\TestingComment;
use App\Models\TestingCompany;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class TestingController extends Controller
{
    /**
     * INDEX
     * Menampilkan daftar testing untuk pembimbing.
     */
    public function index(Request $request)
    {
        $query = Testing::with([
            'user',
            'testingCompany',
        ])->whereHas('user', function ($q) {
            $q->where('role', 'siswa');
        });

        /*
        |--------------------------------------------------------------------------
        | FILTER KELOMPOK
        |--------------------------------------------------------------------------
        */
        if ($request->filled('kelompok')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('role', 'siswa')
                    ->where('kelompok', $request->kelompok);
            });
        }

        /*
        |--------------------------------------------------------------------------
        | SEARCH
        |--------------------------------------------------------------------------
        */
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('modul', 'like', '%'.$search.'%')
                    ->orWhere('feature', 'like', '%'.$search.'%')
                    ->orWhere(
                        'laporan_testing',
                        'like',
                        '%'.$search.'%'
                    )
                    ->orWhere(
                        'tester_name',
                        'like',
                        '%'.$search.'%'
                    )
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where(
                            'name',
                            'like',
                            '%'.$search.'%'
                        );
                    })
                    ->orWhereHas(
                        'testingCompany',
                        function ($companyQuery) use ($search) {
                            $companyQuery
                                ->where(
                                    'nama_pt',
                                    'like',
                                    '%'.$search.'%'
                                )
                                ->orWhere(
                                    'singkatan',
                                    'like',
                                    '%'.$search.'%'
                                );
                        }
                    );
            });
        }

        /*
        |--------------------------------------------------------------------------
        | FILTER PT
        |--------------------------------------------------------------------------
        */
        if ($request->filled('pt')) {
            $query->where(
                'testing_company_id',
                $request->pt
            );
        }

        /*
        |--------------------------------------------------------------------------
        | FILTER LEVEL
        |--------------------------------------------------------------------------
        */
        if ($request->filled('level')) {
            $query->where(
                'level',
                $request->level
            );
        }

        /*
        |--------------------------------------------------------------------------
        | FILTER PRIORITY
        |--------------------------------------------------------------------------
        */
        if ($request->filled('priority')) {
            $query->where(
                'priority',
                $request->priority
            );
        }

        /*
        |--------------------------------------------------------------------------
        | JUMLAH DATA PER HALAMAN
        |--------------------------------------------------------------------------
        */
        $perPage = $request->get('show', 10);

        if (! in_array($perPage, [5, 10, 15, 25])) {
            $perPage = 10;
        }

        /*
        |--------------------------------------------------------------------------
        | DATA TESTING
        |--------------------------------------------------------------------------
        */
        $testings = $query
            ->latest('date_found')
            ->latest('id')
            ->paginate($perPage)
            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | DATA PT
        |--------------------------------------------------------------------------
        */
        $companies = TestingCompany::orderBy('nama_pt')
            ->get();

        return view(
            'pembimbing.testing.index',
            compact(
                'testings',
                'companies',
                'perPage'
            )
        );
    }

    /**
     * SHOW
     * Menampilkan detail testing.
     */
    public function show(
        Request $request,
        Testing $testing
    ) {
        $testing->load([
            'user',
            'testingCompany',
            'comments.user',
        ]);

        /*
        |--------------------------------------------------------------------------
        | VALIDASI USER
        |--------------------------------------------------------------------------
        */
        if (
            ! $testing->user ||
            $testing->user->role !== 'siswa'
        ) {
            abort(403);
        }

        /*
        |--------------------------------------------------------------------------
        | VALIDASI KELOMPOK
        |--------------------------------------------------------------------------
        |
        | Kalau pembimbing sedang melihat Kelompok 1,
        | dia tidak boleh membuka testing Kelompok 2
        | hanya dengan mengganti ID URL.
        |
        */
        if (
            $request->filled('kelompok') &&
            $testing->user->kelompok !== $request->kelompok
        ) {
            abort(403);
        }

        /*
        |--------------------------------------------------------------------------
        | CATATAN PEMBIMBING
        |--------------------------------------------------------------------------
        */
        $comments = $testing->comments;

        return view(
            'pembimbing.testing.show',
            compact(
                'testing',
                'comments'
            )
        );
    }

    /**
     * STORE CATATAN
     * Menambahkan catatan baru.
     */
    public function storeCatatan(
        Request $request,
        Testing $testing
    ) {
        $testing->load('user');

        /*
        |--------------------------------------------------------------------------
        | VALIDASI USER
        |--------------------------------------------------------------------------
        */
        if (
            ! $testing->user ||
            $testing->user->role !== 'siswa'
        ) {
            abort(403);
        }

        /*
        |--------------------------------------------------------------------------
        | VALIDASI KELOMPOK
        |--------------------------------------------------------------------------
        */
        if (
            $request->filled('kelompok') &&
            $testing->user->kelompok !== $request->kelompok
        ) {
            abort(403);
        }

        /*
        |--------------------------------------------------------------------------
        | VALIDASI CATATAN
        |--------------------------------------------------------------------------
        */
        $validated = $request->validate([
            'catatan' => [
                'required',
                'string',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | SIMPAN CATATAN
        |--------------------------------------------------------------------------
        */
        TestingComment::create([
            'testing_id' => $testing->id,
            'user_id' => Auth::id(),
            'catatan' => $validated['catatan'],
        ]);

        /*
        |--------------------------------------------------------------------------
        | KEMBALI KE DETAIL
        |--------------------------------------------------------------------------
        */
        return redirect(
            route(
                'pembimbing.testing.show',
                [
                    'testing' => $testing->id,
                    'kelompok' => $request->input('kelompok'),
                ]
            ).'#catatan-section'
        )->with(
            'success',
            'Catatan pembimbing berhasil ditambahkan.'
        );
    }

    /**
     * UPDATE CATATAN
     * Mengubah catatan milik pembimbing yang sedang login.
     */
    public function updateCatatan(
        Request $request,
        Testing $testing,
        TestingComment $comment
    ) {
        $testing->load('user');

        /*
        |--------------------------------------------------------------------------
        | VALIDASI USER
        |--------------------------------------------------------------------------
        */
        if (
            ! $testing->user ||
            $testing->user->role !== 'siswa'
        ) {
            abort(403);
        }

        /*
        |--------------------------------------------------------------------------
        | VALIDASI KELOMPOK
        |--------------------------------------------------------------------------
        */
        if (
            $request->filled('kelompok') &&
            $testing->user->kelompok !== $request->kelompok
        ) {
            abort(403);
        }

        /*
        |--------------------------------------------------------------------------
        | PASTIKAN CATATAN MILIK TESTING INI
        |--------------------------------------------------------------------------
        */
        if (
            $comment->testing_id !== $testing->id
        ) {
            abort(403);
        }

        /*
        |--------------------------------------------------------------------------
        | PASTIKAN CATATAN MILIK PEMBIMBING LOGIN
        |--------------------------------------------------------------------------
        */
        if (
            $comment->user_id !== Auth::id()
        ) {
            abort(403);
        }

        /*
        |--------------------------------------------------------------------------
        | VALIDASI CATATAN
        |--------------------------------------------------------------------------
        */
        $validated = $request->validate([
            'catatan' => [
                'required',
                'string',
            ],
        ]);

        $catatan = trim($validated['catatan']);

        if (trim((string) $comment->catatan) === $catatan) {
            return redirect(
                route(
                    'pembimbing.testing.show',
                    [
                        'testing' => $testing->id,
                        'kelompok' => $request->input('kelompok'),
                    ]
                ).'#catatan-section'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | UPDATE
        |--------------------------------------------------------------------------
        */
        $comment->update([
            'catatan' => $catatan,
        ]);

        /*
        |--------------------------------------------------------------------------
        | KEMBALI KE DETAIL
        |--------------------------------------------------------------------------
        */
        return redirect(
            route(
                'pembimbing.testing.show',
                [
                    'testing' => $testing->id,
                    'kelompok' => $request->input('kelompok'),
                ]
            ).'#catatan-section'
        )->with(
            'success',
            'Catatan pembimbing berhasil diperbarui.'
        );
    }

    /**
     * DESTROY CATATAN
     * Menghapus catatan milik pembimbing yang sedang login.
     */
    public function destroyCatatan(
        Request $request,
        Testing $testing,
        TestingComment $comment
    ) {
        $testing->load('user');

        /*
        |--------------------------------------------------------------------------
        | VALIDASI USER
        |--------------------------------------------------------------------------
        */
        if (
            ! $testing->user ||
            $testing->user->role !== 'siswa'
        ) {
            abort(403);
        }

        /*
        |--------------------------------------------------------------------------
        | VALIDASI KELOMPOK
        |--------------------------------------------------------------------------
        */
        if (
            $request->filled('kelompok') &&
            $testing->user->kelompok !== $request->kelompok
        ) {
            abort(403);
        }

        /*
        |--------------------------------------------------------------------------
        | PASTIKAN CATATAN MILIK TESTING INI
        |--------------------------------------------------------------------------
        */
        if (
            $comment->testing_id !== $testing->id
        ) {
            abort(403);
        }

        /*
        |--------------------------------------------------------------------------
        | PASTIKAN CATATAN MILIK PEMBIMBING LOGIN
        |--------------------------------------------------------------------------
        */
        if (
            $comment->user_id !== Auth::id()
        ) {
            abort(403);
        }

        /*
        |--------------------------------------------------------------------------
        | HAPUS
        |--------------------------------------------------------------------------
        */
        $comment->delete();

        /*
        |--------------------------------------------------------------------------
        | KEMBALI KE DETAIL
        |--------------------------------------------------------------------------
        */
        return redirect(
            route(
                'pembimbing.testing.show',
                [
                    'testing' => $testing->id,
                    'kelompok' => $request->input('kelompok'),
                ]
            ).'#catatan-section'
        )->with(
            'success',
            'Catatan pembimbing berhasil dihapus.'
        );
    }

    /**
     * Tambah PT dari halaman Bug / Testing PM.
     */
    public function storeCompany(Request $request): RedirectResponse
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

        $company = TestingCompany::create($validated);

        return $this->redirectAfterCompanyChange($request, $company)
            ->with('success', 'PT berhasil ditambahkan.');
    }

    /**
     * Perbarui PT dari halaman Bug / Testing PM.
     */
    public function updateCompany(Request $request, TestingCompany $company): RedirectResponse
    {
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

        $company->fill($validated);

        if (! $company->isDirty()) {
            return $this->redirectAfterCompanyChange($request, $company);
        }

        $company->save();

        return $this->redirectAfterCompanyChange($request, $company)
            ->with('success', 'Data PT berhasil diperbarui.');
    }

    /**
     * Hapus PT yang belum memiliki laporan Bug / Request.
     */
    public function destroyCompany(Request $request, TestingCompany $company): RedirectResponse
    {
        if ($company->testings()->exists()) {
            return $this->redirectAfterCompanyChange($request)
                ->with('error', 'PT tidak dapat dihapus karena masih memiliki laporan.');
        }

        if ($company->projects()->exists()) {
            return $this->redirectAfterCompanyChange($request)
                ->with('error', 'PT tidak dapat dihapus karena masih memiliki project.');
        }

        $company->delete();

        return $this->redirectAfterCompanyChange($request)
            ->with('success', 'PT berhasil dihapus.');
    }

    /**
     * Kembalikan PM ke halaman asal pengelolaan PT.
     * Halaman Bug / Request mengirim "redirect=orders" agar tidak berpindah menu.
     */
    private function redirectAfterCompanyChange(Request $request, ?TestingCompany $company = null): RedirectResponse
    {
        if ($request->input('redirect') === 'orders') {
            return redirect()->route('pembimbing.orders.index', array_filter([
                'jenis' => 'bug',
                'company' => $company?->id,
            ]));
        }

        return redirect()->route('pembimbing.testing.index', array_filter([
            'pt' => $company?->id,
        ]));
    }
}
