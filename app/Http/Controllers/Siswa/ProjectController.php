<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Project;
use App\Models\TestingCompany;
use App\Support\ProjectRules;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ProjectController extends Controller
{
    /**
     * Daftar seluruh Project (akses bersama untuk semua Tester).
     */
    public function index(Request $request): View
    {
        return view('projects.index', [
            'projects' => $this->projects($request),
            'perPage' => $this->perPage($request),
            'cari' => trim((string) $request->input('cari')),
            'statusFilter' => (string) $request->input('status'),
            'routePrefix' => 'siswa',
            'canCreate' => Auth::user()?->role === 'siswa',
            'canEdit' => Auth::user()?->role === 'siswa',
            'canDelete' => Auth::user()?->role === 'siswa',
            'canManage' => false,
        ]);
    }

    public function create(): View
    {
        $this->pastikanTester();

        return view('projects.create', [
            'companies' => TestingCompany::orderBy('nama_pt')->get(),
            'routePrefix' => 'siswa',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->pastikanTester();

        $validated = ProjectRules::validate($request);

        $project = Project::create([
            'no_project' => Project::generateNoProject(),
            'nama_project' => $validated['nama_project'],
            'kategori_pt' => $validated['kategori_pt'],
            'testing_company_id' => $validated['testing_company_id'] ?? null,
            'tanggal_start' => $validated['tanggal_start'],
            'deadline' => $validated['deadline'],
            'notes' => $validated['notes'] ?? null,
            'status' => Project::STATUS_TERBUKA,
            'created_by' => Auth::id(),
        ]);

        return redirect()
            ->route('siswa.projects.show', $project)
            ->with('success', 'Project '.$project->no_project.' berhasil dibuat.');
    }

    public function show(Request $request, Project $project): View
    {
        $project->load([
            'testingCompany',
            'creator',
        ]);

        $ordersQuery = $project->orders()
            ->with(['programmer', 'testingCompany'])
            ->orderByDesc('id');

        $totalOrders = (clone $ordersQuery)->count();
        $unfinishedOrdersCount = (clone $ordersQuery)
            ->where('status', '!=', Order::STATUS_LIVE)
            ->count();

        $orders = $ordersQuery
            ->paginate($this->perPage($request))
            ->withQueryString();

        return view('projects.show', [
            'project' => $project,
            'orders' => $orders,
            'totalOrders' => $totalOrders,
            'completedOrders' => $totalOrders - $unfinishedOrdersCount,
            'unfinishedOrdersCount' => $unfinishedOrdersCount,
            'perPage' => $this->perPage($request),
            'routePrefix' => 'siswa',
            'canEdit' => Auth::user()?->role === 'siswa',
            'canDelete' => $this->isOwner($project),
            'canManage' => false,
            'destroyRouteName' => 'siswa.projects.destroy',
            'orderShowRouteName' => null,
            'orderEditRouteName' => null,
            'orderDestroyRouteName' => null,
        ]);
    }

    public function edit(Request $request, Project $project): View
    {
        $this->pastikanTester();

        return view('projects.edit', [
            'project' => $project,
            'companies' => TestingCompany::orderBy('nama_pt')->get(),
            'routePrefix' => 'siswa',
            'fromIndex' => $request->query('kembali') === 'daftar',
        ]);
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $this->pastikanTester();

        $validated = ProjectRules::validate($request);

        $project->fill([
            'nama_project' => $validated['nama_project'],
            'kategori_pt' => $validated['kategori_pt'],
            'testing_company_id' => $validated['testing_company_id'] ?? null,
            'tanggal_start' => $validated['tanggal_start'],
            'deadline' => $validated['deadline'],
            'notes' => $validated['notes'] ?? null,
        ]);

        if (! $project->isDirty()) {
            return back();
        }

        $project->save();

        if ($request->input('return_to') === 'daftar') {
            return redirect()
                ->route('siswa.projects.index')
                ->with('success', 'Project berhasil diperbarui.');
        }

        return redirect()
            ->route('siswa.projects.show', $project)
            ->with('success', 'Project berhasil diperbarui.');
    }

    /**
     * Hapus Project milik Tester. Tester tidak dapat menghapus Project
     * buatan PM atau Tester lain.
     */
    public function destroy(Project $project): RedirectResponse
    {
        $this->pastikanTester();
        $this->pastikanPemilik($project);

        if ($project->orders()->exists()) {
            return redirect()
                ->route('siswa.projects.show', $project)
                ->with('error', 'Project tidak dapat dihapus karena masih memiliki Order.');
        }

        $noProject = $project->no_project;
        $project->delete();

        return redirect()
            ->route('siswa.projects.index')
            ->with('success', 'Project '.$noProject.' berhasil dihapus.');
    }

    private function pastikanTester(): void
    {
        abort_unless(
            Auth::user()?->role === 'siswa',
            403,
            'Hanya Tester yang dapat membuat Project.'
        );
    }

    private function isOwner(Project $project): bool
    {
        return Auth::user()?->role === 'siswa'
            && $project->creator?->role === 'siswa'
            && (int) $project->created_by === (int) Auth::id();
    }

    private function pastikanPemilik(Project $project): void
    {
        abort_unless(
            $this->isOwner($project),
            403,
            'Hanya pembuat Project yang dapat menghapus Project ini.'
        );
    }

    private function projects(Request $request)
    {
        $cari = trim((string) $request->input('cari'));
        $statusFilter = (string) $request->input('status');

        return Project::query()
            ->with(['testingCompany', 'creator'])
            ->withCount('orders')
            ->withCount([
                'orders as completed_orders_count' => fn ($query) => $query
                    ->where('status', Order::STATUS_LIVE),
            ])
            ->when($statusFilter !== '', fn ($query) => $query->where('status', $statusFilter))
            ->when($cari !== '', function ($query) use ($cari): void {
                $query->where(function ($subQuery) use ($cari): void {
                    $subQuery->where('no_project', 'like', "%{$cari}%")
                        ->orWhere('nama_project', 'like', "%{$cari}%")
                        ->orWhere('notes', 'like', "%{$cari}%")
                        ->orWhereHas('testingCompany', function ($companyQuery) use ($cari): void {
                            $companyQuery->where('nama_pt', 'like', "%{$cari}%")
                                ->orWhere('singkatan', 'like', "%{$cari}%");
                        });
                });
            })
            ->latest('id')
            ->paginate($this->perPage($request))
            ->withQueryString();
    }

    private function perPage(Request $request): int
    {
        $perPage = (int) $request->query('show', 10);

        return in_array($perPage, [5, 10, 15, 25], true) ? $perPage : 10;
    }
}
