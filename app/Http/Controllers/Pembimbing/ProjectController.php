<?php

namespace App\Http\Controllers\Pembimbing;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Project;
use App\Models\TestingCompany;
use App\Support\ProjectRules;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProjectController extends Controller
{
    /**
     * Daftar seluruh Project (PM dan Admin hanya melihat).
     */
    public function index(Request $request): View
    {
        return view('projects.index', [
            'projects' => $this->projects($request),
            'perPage' => $this->perPage($request),
            'cari' => trim((string) $request->input('cari')),
            'statusFilter' => (string) $request->input('status'),
            'routePrefix' => 'pembimbing',
            'canCreate' => Auth::user()?->role === 'pembimbing',
            'canEdit' => Auth::user()?->role === 'pembimbing',
            'canDelete' => Auth::user()?->role === 'pembimbing',
            'onlyOwn' => false,
            'canManage' => Auth::user()?->role === 'pembimbing',
        ]);
    }

    public function create(): View
    {
        $this->pastikanPembimbing();

        return view('projects.create', [
            'companies' => TestingCompany::orderBy('nama_pt')->get(),
            'routePrefix' => 'pembimbing',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->pastikanPembimbing();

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
            ->route('pembimbing.projects.show', $project)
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
            'routePrefix' => 'pembimbing',
            'canEdit' => Auth::user()?->role === 'pembimbing',
            'canDelete' => Auth::user()?->role === 'pembimbing',
            'canManage' => Auth::user()?->role === 'pembimbing',
            'destroyRouteName' => 'pembimbing.projects.destroy',
            'orderShowRouteName' => 'pembimbing.orders.show',
            'orderEditRouteName' => 'pembimbing.orders.edit',
            'orderDestroyRouteName' => 'pembimbing.projects.orders.destroy',
        ]);
    }

    public function edit(Request $request, Project $project): View
    {
        $this->pastikanPembimbing();

        return view('projects.edit', [
            'project' => $project,
            'companies' => TestingCompany::orderBy('nama_pt')->get(),
            'routePrefix' => 'pembimbing',
            'fromIndex' => $request->query('kembali') === 'daftar',
        ]);
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $this->pastikanPembimbing();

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
                ->route('pembimbing.projects.index')
                ->with('success', 'Project berhasil diperbarui.');
        }

        return redirect()
            ->route('pembimbing.projects.show', $project)
            ->with('success', 'Project berhasil diperbarui.');
    }

    /**
     * Tutup atau buka kembali Project.
     *
     * Project hanya dapat ditutup jika seluruh Order sudah Done – To Live.
     * Project yang ditutup tidak otomatis dibuka kembali walau ada Order
     * yang dibuka kembali; PM harus membukanya sendiri.
     */
    public function updateStatus(Request $request, Project $project): RedirectResponse
    {
        $this->pastikanPembimbing();

        $validated = $request->validate([
            'aksi' => ['required', Rule::in(['tutup', 'buka'])],
        ]);

        if ($validated['aksi'] === 'tutup') {
            if ($project->isClosed()) {
                return redirect()
                    ->route('pembimbing.projects.show', $project)
                    ->with('error', 'Project ini sudah tertutup.');
            }

            $belumSelesai = $project->unfinishedOrdersCount();

            if ($belumSelesai > 0) {
                return redirect()
                    ->route('pembimbing.projects.show', $project)
                    ->with('error', "Project tidak dapat ditutup karena masih ada {$belumSelesai} Order yang belum selesai.");
            }

            $project->update([
                'status' => Project::STATUS_TERTUTUP,
                'closed_at' => now(),
            ]);

            return redirect()
                ->route('pembimbing.projects.show', $project)
                ->with('success', 'Project berhasil ditutup.');
        }

        if ($project->isOpen()) {
            return redirect()
                ->route('pembimbing.projects.show', $project)
                ->with('error', 'Project ini sudah terbuka.');
        }

        $project->update([
            'status' => Project::STATUS_TERBUKA,
            'closed_at' => null,
        ]);

        return redirect()
            ->route('pembimbing.projects.show', $project)
            ->with('success', 'Project berhasil dibuka kembali.');
    }

    /**
     * Hapus Project. Project yang masih memiliki Order tidak dapat dihapus
     * agar pengelompokan Order tetap utuh.
     */
    public function destroy(Project $project): RedirectResponse
    {
        $this->pastikanPembimbing();

        if ($project->orders()->exists()) {
            return redirect()
                ->route('pembimbing.projects.show', $project)
                ->with('error', 'Project tidak dapat dihapus karena masih memiliki Order.');
        }

        $noProject = $project->no_project;
        $project->delete();

        return redirect()
            ->route('pembimbing.projects.index')
            ->with('success', 'Project '.$noProject.' berhasil dihapus.');
    }

    /**
     * Lepas Order dari Project. Order tidak dihapus sehingga tetap tampil
     * di menu Bug / Request.
     */
    public function destroyOrder(Project $project, Order $order): RedirectResponse
    {
        $this->pastikanPembimbing();

        abort_unless((int) $order->project_id === (int) $project->id, 404);

        $order->update(['project_id' => null]);

        return redirect()
            ->route('pembimbing.projects.show', $project)
            ->with('success', 'Order '.$order->no_order.' dihapus dari Project.');
    }

    private function pastikanPembimbing(): void
    {
        abort_unless(
            Auth::user()?->role === 'pembimbing',
            403,
            'Hanya PM yang dapat mengelola Project.'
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
