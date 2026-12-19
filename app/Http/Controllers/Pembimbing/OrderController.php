<?php

namespace App\Http\Controllers\Pembimbing;

use App\Http\Controllers\Controller;
use App\Models\Feature;
use App\Models\Modul;
use App\Models\Order;
use App\Models\OrderComment;
use App\Models\OrderProgressLog;
use App\Models\Project;
use App\Models\SaranPerbaikan;
use App\Models\Testing;
use App\Models\TestingCompany;
use App\Models\User;
use App\Support\ListPagination;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderController extends Controller
{
    private const LEVELS = ['Level 1', 'Level 2', 'Level 3', 'Level 4', 'Level 5'];

    private const PRIORITIES = ['Low', 'Medium', 'High'];

    private const STATUSES = [
        Order::STATUS_ONGOING,
        Order::STATUS_DEV,
        Order::STATUS_QC,
        Order::STATUS_LIVE,
    ];

    public function index(Request $request): View
    {
        $jenis = $request->query('jenis', 'bug');

        if (! in_array($jenis, ['bug', 'saran'], true)) {
            $jenis = 'bug';
        }

        // Input form kosong dikirim sebagai null (ConvertEmptyStringsToNull),
        // jadi di-cast ke string agar filter kosong tidak ikut menyaring data.
        $cari = trim((string) $request->input('cari'));
        $statusFilter = (string) $request->input('status');
        $companyFilter = (string) $request->input('company');
        $programmerFilter = (string) $request->input('programmer');
        $weeklyFilter = (string) $request->input('weekly');
        $projectFilter = (string) $request->input('project');
        $pmFilter = (string) $request->input('pm');

        $perPage = (int) $request->query('show', 5);

        if (! in_array($perPage, [5, 10, 15, 25, 50, 100], true)) {
            $perPage = 5;
        }

        $orders = null;
        $saran = null;

        if ($jenis === 'saran') {
            $saran = SaranPerbaikan::query()
                ->with(['user', 'reviewer', 'catatanPembimbing.pembimbing'])
                ->when($cari !== '', function ($query) use ($cari) {
                    $query->where(function ($subQuery) use ($cari) {
                        $subQuery->where('pt', 'like', "%{$cari}%")
                            ->orWhere('fitur', 'like', "%{$cari}%")
                            ->orWhere('temuan', 'like', "%{$cari}%")
                            ->orWhere('saran', 'like', "%{$cari}%")
                            ->orWhereHas('user', function ($userQuery) use ($cari) {
                                $userQuery->where('name', 'like', "%{$cari}%");
                            });
                    });
                })
                ->when($statusFilter !== '', function ($query) use ($statusFilter) {
                    $query->where('status', $statusFilter);
                })
                ->latest()
                ->paginate($perPage)
                ->withQueryString();
        } else {
            $query = Order::query()
                ->with(['testingCompany', 'programmer', 'creator'])
                ->latest('id');

            if ($statusFilter !== '') {
                $query->where('status', $statusFilter);
            }

            if ($companyFilter !== '') {
                $query->where('testing_company_id', $companyFilter);
            }

            if ($programmerFilter !== '') {
                $query->where('assigned_programmer_id', $programmerFilter);
            }

            if ($weeklyFilter !== '') {
                $query->where('weekly_meeting_status', $weeklyFilter);
            }

            if ($projectFilter !== '') {
                $query->where('project_id', $projectFilter);
            }

            if ($pmFilter !== '') {
                $query->where('created_by', $pmFilter);
            }

            if ($cari !== '') {
                $query->where(function ($subQuery) use ($cari) {
                    $subQuery->where('no_order', 'like', "%{$cari}%")
                        ->orWhere('modul', 'like', "%{$cari}%")
                        ->orWhere('feature', 'like', "%{$cari}%")
                        ->orWhere('laporan_testing', 'like', "%{$cari}%");
                });
            }

            $orders = $query->paginate($perPage)->withQueryString();
        }

        $companies = TestingCompany::orderBy('nama_pt')->get();

        // PT yang sedang dipilih pada filter, sekaligus target tombol Edit / Hapus PT.
        $selectedCompany = $companies->first(
            fn (TestingCompany $company): bool => (string) $company->id === $companyFilter
        );

        return view('pembimbing.orders.index', [
            'jenis' => $jenis,
            'orders' => $orders,
            'saran' => $saran,
            'perPage' => $perPage,
            'companies' => $companies,
            'selectedCompany' => $selectedCompany,
            'statusFilter' => $statusFilter,
            'companyFilter' => $companyFilter,
            'programmerFilter' => $programmerFilter,
            'weeklyFilter' => $weeklyFilter,
            'projectFilter' => $projectFilter,
            'pmFilter' => $pmFilter,
            'projects' => Project::with('testingCompany')->orderBy('no_project')->get(),
            'programmers' => $this->programmers(),
            'pms' => $this->pms(),
            'cari' => $cari,
        ]);
    }

    /**
     * Form order. Jika diakses dari tombol approve temuan, data ikut terisi.
     * Jika temuan sudah memiliki order, form menarik data order tersebut
     * dan disimpan sebagai pembaruan, bukan order baru.
     */
    public function create(Request $request): View
    {
        $testing = null;
        $order = null;

        if ($request->filled('testing')) {
            $testing = Testing::query()
                ->with(['testingCompany', 'user'])
                ->findOrFail($request->integer('testing'));

            abort_unless(
                $testing->user !== null && $testing->user->role === 'siswa',
                404
            );

            $order = $testing->order;
        }

        // PT dari filter daftar order dipakai sebagai pilihan awal form,
        // tetapi tetap harus dipilih manual bila filter daftar "Semua PT".
        $selectedCompanyId = null;
        $requestedCompanyId = $request->integer('company');

        if ($requestedCompanyId > 0) {
            $selectedCompanyId = TestingCompany::whereKey($requestedCompanyId)->value('id');
        }

        return view('pembimbing.orders.create', [
            'testing' => $testing,
            'order' => $order,
            'reopen' => false,
            'selectedCompanyId' => $selectedCompanyId,
            'companies' => TestingCompany::orderBy('nama_pt')->get(),
            'projectOptions' => $this->projectOptions($order),
            'programmers' => $this->programmers(),
            'moduls' => Modul::orderBy('nama')->get(),
            'features' => Feature::namaOptions($order?->feature ?? $testing?->feature),
            'levels' => self::LEVELS,
            'priorities' => self::PRIORITIES,
        ]);
    }

    /**
     * Form buka kembali order ke Ongoing.
     *
     * Memakai form seperti buat order dengan isi data order yang sedang
     * dibuka kembali, supaya PM dapat menyesuaikan datanya sebelum disimpan.
     */
    public function reopenForm(Order $order): View
    {
        $order->load('testing.testingCompany');

        return view('pembimbing.orders.create', [
            'testing' => $order->testing,
            'order' => $order,
            'reopen' => true,
            'companies' => TestingCompany::orderBy('nama_pt')->get(),
            'projectOptions' => $this->projectOptions($order),
            'programmers' => $this->programmers(),
            'moduls' => Modul::orderBy('nama')->get(),
            'features' => Feature::namaOptions($order->feature),
            'levels' => self::LEVELS,
            'priorities' => self::PRIORITIES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateOrder($request);

        if (! empty($validated['testing_id'])) {
            $existingOrder = Order::query()
                ->where('testing_id', $validated['testing_id'])
                ->first();

            if ($existingOrder) {
                return redirect()
                    ->route('pembimbing.orders.show', $existingOrder)
                    ->with('error', 'Temuan ini sudah memiliki order.');
            }
        }

        $order = DB::transaction(function () use ($validated, $request) {
            $company = TestingCompany::findOrFail($validated['testing_company_id']);

            $bukti = null;

            if ($request->hasFile('bukti')) {
                if (! empty($validated['testing_id'])) {
                    // Order dari temuan: bukti disimpan sebagai foto milik tester.
                    $this->simpanBuktiTester(
                        $request,
                        Testing::findOrFail($validated['testing_id'])
                    );
                } else {
                    $bukti = $this->simpanBukti($request);
                }
            }

            $order = Order::create([
                'no_order' => Order::generateNoOrder($company->id, $company->singkatan),
                'project_id' => $validated['project_id'] ?? null,
                'testing_id' => $validated['testing_id'] ?? null,
                'testing_company_id' => $company->id,
                'created_by' => Auth::id(),
                'assigned_programmer_id' => $validated['assigned_programmer_id'] ?? null,
                'modul' => $validated['modul'],
                'feature' => $validated['feature'],
                'laporan_testing' => $validated['laporan_testing'],
                'bukti' => $bukti,
                'level' => $validated['level'],
                'priority' => $validated['priority'],
                'status' => Order::STATUS_ONGOING,
                'weekly_meeting_status' => Order::WEEKLY_NOT_DISCUSSED,
                'deadline' => $validated['deadline'] ?? null,
                'approved_at' => now(),
            ]);

            // Catat programmer pertama untuk riwayat penugasan order.
            if ($order->assigned_programmer_id !== null) {
                $order->assignments()->create([
                    'programmer_id' => $order->assigned_programmer_id,
                    'assigned_by' => Auth::id(),
                ]);

                // Order ongoing langsung masuk agenda weekly programmer.
                $order->attachToLatestWeeklyMeeting();
            }

            if (! empty($validated['testing_id'])) {
                Testing::query()
                    ->whereKey($validated['testing_id'])
                    ->update([
                        'approval_status' => Testing::APPROVAL_APPROVED,
                        'approved_by' => Auth::id(),
                        'approved_at' => now(),
                    ]);
            }

            return $order;
        });

        return redirect()
            ->route('pembimbing.orders.show', $order)
            ->with('success', 'Order '.$order->no_order.' berhasil dibuat.');
    }

    public function show(Request $request, Order $order): View
    {
        $order->load([
            'project',
            'testingCompany',
            'programmer',
            'creator',
            'testing.user',
            'testing.comments.user',
            'comments.user',
            'progressLogs.user',
            'weeklyMeetings',
            'histories.user',
        ]);

        $fromProject = $request->query('kembali') === 'project' && $order->project_id !== null;

        return view('orders.show', [
            'order' => $order,
            'backRoute' => $fromProject
                ? ($this->rememberedProjectUrl($order->project_id) ?? route('pembimbing.projects.show', $order->project_id)).'#checklist'
                : ListPagination::url('pembimbing.orders.index'),
            'backLabel' => $fromProject ? 'Kembali ke Checklist Project' : 'Kembali',
            'forumRoute' => route('pembimbing.orders.forum.store', $order),
            'statusRoute' => route('pembimbing.orders.status', $order),
            'editRoute' => route('pembimbing.orders.edit', $order),
            'reopenRoute' => route('pembimbing.orders.reopen.edit', $order),
            'canAttach' => true,
        ]);
    }

    /**
     * URL detail Project terakhir (termasuk halaman checklist) bila ada.
     */
    private function rememberedProjectUrl(int $projectId): ?string
    {
        $path = parse_url(route('pembimbing.projects.show', $projectId), PHP_URL_PATH);

        return is_string($path) ? ListPagination::urlForPath($path) : null;
    }

    public function edit(Request $request, Order $order): View
    {
        $order->load('testing.testingCompany', 'testing.comments.user');

        $fromProject = $request->query('kembali') === 'project' && $order->project_id !== null;

        return view('pembimbing.orders.edit', [
            'order' => $order,
            'testing' => $order->testing,
            'fromProject' => $fromProject,
            'companies' => TestingCompany::orderBy('nama_pt')->get(),
            'projectOptions' => $this->projectOptions($order),
            'programmers' => $this->programmers(),
            'moduls' => Modul::orderBy('nama')->get(),
            'features' => Feature::namaOptions($order->feature),
            'levels' => self::LEVELS,
            'priorities' => self::PRIORITIES,
        ]);
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $validated = $this->validateOrder($request);

        $order->loadMissing('testing');

        $order->fill([
            'project_id' => $validated['project_id'] ?? null,
            'testing_company_id' => $validated['testing_company_id'],
            'assigned_programmer_id' => $validated['assigned_programmer_id'] ?? null,
            'modul' => $validated['modul'],
            'feature' => $validated['feature'],
            'laporan_testing' => $validated['laporan_testing'],
            'level' => $validated['level'],
            'priority' => $validated['priority'],
            'deadline' => $validated['deadline'] ?? null,
        ]);

        $returnToProject = $request->input('return_to') === 'project' && $order->project_id !== null;

        $hasNewBukti = $request->hasFile('bukti');

        if (! $hasNewBukti && ! $order->isDirty()) {
            if ($returnToProject) {
                return redirect()
                    ->route('pembimbing.orders.show', ['order' => $order, 'kembali' => 'project'])
                    ->with('success', 'Tidak ada perubahan pada Order.');
            }

            return back();
        }

        $bukti = $order->bukti;

        if ($hasNewBukti) {
            if ($order->testing) {
                // Order dari temuan: bukti yang diedit adalah foto milik tester.
                $this->simpanBuktiTester($request, $order->testing);
            } else {
                if ($order->bukti) {
                    Storage::disk('public')->delete($order->bukti);
                }

                $bukti = $this->simpanBukti($request);
            }
        }

        $order->bukti = $bukti;

        $previousProgrammerId = $order->getOriginal('assigned_programmer_id');

        DB::transaction(function () use ($order, $previousProgrammerId): void {
            $order->save();

            // Agenda mengikuti programmer yang bertanggung jawab sekarang.
            $order->reassignWeeklyMeetings($previousProgrammerId);

            // Catat perpindahan programmer untuk riwayat order.
            if ((int) $previousProgrammerId !== (int) $order->assigned_programmer_id) {
                $order->assignments()->create([
                    'programmer_id' => $order->assigned_programmer_id,
                    'previous_programmer_id' => $previousProgrammerId,
                    'assigned_by' => Auth::id(),
                ]);
            }
        });

        if ($returnToProject) {
            return redirect()
                ->route('pembimbing.orders.show', ['order' => $order, 'kembali' => 'project'])
                ->with('success', 'Order berhasil diperbarui.');
        }

        return redirect()
            ->route('pembimbing.orders.show', $order)
            ->with('success', 'Order berhasil diperbarui.');
    }

    /**
     * Simpan data order lalu buka kembali ke Ongoing.
     *
     * Order langsung muncul di menu Bug / Request programmer yang ditugaskan
     * dan status weekly meeting otomatis menjadi Bug.
     */
    public function reopen(Request $request, Order $order): RedirectResponse
    {
        if ($order->status === Order::STATUS_ONGOING) {
            return redirect()
                ->route('pembimbing.orders.show', $order)
                ->with('error', 'Order ini sudah berstatus Ongoing.');
        }

        $validated = $this->validateOrder($request);

        $order->loadMissing('testing');

        $order->fill([
            'project_id' => $validated['project_id'] ?? null,
            'testing_company_id' => $validated['testing_company_id'],
            'assigned_programmer_id' => $validated['assigned_programmer_id'] ?? null,
            'modul' => $validated['modul'],
            'feature' => $validated['feature'],
            'laporan_testing' => $validated['laporan_testing'],
            'level' => $validated['level'],
            'priority' => $validated['priority'],
            'deadline' => $validated['deadline'] ?? null,
        ]);

        $bukti = $order->bukti;

        if ($request->hasFile('bukti')) {
            if ($order->testing) {
                // Order dari temuan: bukti yang diedit adalah foto milik tester.
                $this->simpanBuktiTester($request, $order->testing);
            } else {
                if ($order->bukti) {
                    Storage::disk('public')->delete($order->bukti);
                }

                $bukti = $this->simpanBukti($request);
            }
        }

        $order->bukti = $bukti;

        $previousProgrammerId = $order->getOriginal('assigned_programmer_id');

        DB::transaction(function () use ($order, $previousProgrammerId): void {
            $order->status = Order::STATUS_ONGOING;
            $order->finished_at = null;
            $order->save();

            // Agenda mengikuti programmer yang bertanggung jawab sekarang.
            $order->reassignWeeklyMeetings($previousProgrammerId);

            // Order yang sebelumnya selesai bisa belum ada di agenda terbaru.
            // Kalau programmernya ikut berganti, agenda sudah diurus
            // reassignWeeklyMeetings supaya order tidak mundur ke agenda lama.
            if ((int) $previousProgrammerId === (int) $order->assigned_programmer_id) {
                $order->attachToLatestWeeklyMeeting();
            }

            // Catat perpindahan programmer untuk riwayat order.
            if ((int) $previousProgrammerId !== (int) $order->assigned_programmer_id) {
                $order->assignments()->create([
                    'programmer_id' => $order->assigned_programmer_id,
                    'previous_programmer_id' => $previousProgrammerId,
                    'assigned_by' => Auth::id(),
                ]);
            }

            OrderProgressLog::create([
                'order_id' => $order->id,
                'user_id' => Auth::id(),
                'status' => Order::STATUS_ONGOING,
                'catatan' => 'Order dibuka kembali ke Ongoing.',
            ]);

            // Order yang dibuka kembali ditandai Bug di weekly meeting.
            $this->syncWeeklyMeeting($order, Order::STATUS_ONGOING, Order::WEEKLY_BUG);
        });

        return redirect()
            ->route('pembimbing.orders.show', $order)
            ->with('success', 'Order '.$order->no_order.' dibuka kembali ke Ongoing dan ditandai Bug.');
    }

    /**
     * Hapus order beserta lampiran bukti, forum, dan riwayat progresnya.
     */
    public function destroy(Order $order): RedirectResponse
    {
        $lampiran = $order->comments()->pluck('attachment')
            ->concat($order->progressLogs()->pluck('attachment'))
            ->concat([$order->bukti])
            ->filter();

        $noOrder = $order->no_order;

        $order->delete();

        Storage::disk('public')->delete($lampiran->all());

        return redirect()
            ->route('pembimbing.orders.index')
            ->with('success', 'Order '.$noOrder.' berhasil dihapus.');
    }

    /**
     * Update progress order: Ongoing / Done QC / Done – To Dev / Done – To Live.
     * PM juga dapat mengubah status Weekly Meeting saja tanpa mengubah status order.
     *
     * Dipakai PM dari halaman detail order (termasuk aksi Weekly Meeting),
     * sama seperti programmer memperbarui progres order miliknya.
     */
    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['nullable', Rule::in(self::STATUSES)],
            'weekly_status' => ['nullable', Rule::in(array_keys(Order::weeklyStatusOptions()))],
            'catatan' => ['nullable', 'string', 'max:2000'],
            'bukti' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,webp,gif,mp4,webm,mov',
                'max:20480',
            ],
        ]);

        $status = $validated['status'] ?? null;
        $weeklyStatus = $validated['weekly_status'] ?? null;

        if ($status === null && $weeklyStatus === null) {
            throw ValidationException::withMessages([
                'status' => 'Pilih status order atau status weekly meeting.',
            ]);
        }

        // Done QC / Done – To Live selalu menandai weekly meeting Done dan
        // tidak boleh ditimpa status manual maupun hitungan tanggal agenda.
        if (in_array($status ?? $order->status, [Order::STATUS_QC, Order::STATUS_LIVE], true)) {
            $weeklyStatus = Order::WEEKLY_DONE;
        }

        if ($status !== null) {
            $attachment = null;

            if ($request->hasFile('bukti')) {
                $attachment = $request->file('bukti')
                    ->store('order-progress', 'public');
            }

            $order->update([
                'status' => $status,
                'finished_at' => in_array($status, [Order::STATUS_DEV, Order::STATUS_QC, Order::STATUS_LIVE], true)
                    ? now()
                    : null,
            ]);

            OrderProgressLog::create([
                'order_id' => $order->id,
                'user_id' => Auth::id(),
                'status' => $status,
                'catatan' => trim((string) ($validated['catatan'] ?? '')) ?: null,
                'attachment' => $attachment,
            ]);
        }

        $this->syncWeeklyMeeting($order, $status, $weeklyStatus);

        return redirect()
            ->route('pembimbing.orders.show', $order)
            ->with('success', 'Status order berhasil diperbarui.');
    }

    /**
     * Sinkronkan status agenda weekly meeting order dari detail order.
     *
     * Status weekly pilihan PM disimpan manual apa adanya tanpa validasi
     * tanggal agenda, supaya pilihan On Progress tidak kembali menjadi
     * Overdue. Done QC / Done – To Live tetap dikunci Done oleh updateStatus().
     * Validasi tiga tanggal tetap hanya berlaku di halaman Weekly Meeting.
     * Tanpa status manual, status lain dibiarkan supaya hasil pengecekan tetap
     * terlihat.
     */
    private function syncWeeklyMeeting(Order $order, ?string $orderStatus, ?string $weeklyStatus): void
    {
        $weeklyStatus ??= in_array($orderStatus, [Order::STATUS_QC, Order::STATUS_LIVE], true)
            ? Order::WEEKLY_DONE
            : null;

        if ($weeklyStatus === null) {
            return;
        }

        $meeting = $order->weeklyMeetings()
            ->orderByDesc('agenda_date')
            ->orderByDesc('weekly_meetings.id')
            ->first();

        if ($meeting !== null) {
            $meeting->markOrder($order, $weeklyStatus, true);

            return;
        }

        $order->update(['weekly_meeting_status' => $weeklyStatus]);
    }

    /**
     * Kirim pesan forum (PM juga dapat melampirkan foto / video).
     */
    public function storeComment(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
            'attachment' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,webp,gif,mp4,webm,mov',
                'max:20480',
            ],
        ]);

        $attachment = null;

        if ($request->hasFile('attachment')) {
            $attachment = $request->file('attachment')
                ->store('order-forum', 'public');
        }

        OrderComment::create([
            'order_id' => $order->id,
            'user_id' => Auth::id(),
            'body' => $validated['body'],
            'attachment' => $attachment,
        ]);

        return redirect()
            ->route('pembimbing.orders.show', $order)
            ->with('success', 'Pesan forum berhasil dikirim.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateOrder(Request $request): array
    {
        $validated = $request->validate([
            'project_id' => ['nullable', 'integer', 'exists:projects,id'],
            'testing_id' => ['nullable', 'integer', 'exists:testings,id'],
            'testing_company_id' => ['required', 'exists:testing_companies,id'],
            'assigned_programmer_id' => [
                'nullable',
                Rule::exists('users', 'id')->where('role', 'programmer'),
            ],
            'modul' => ['required', 'string', 'max:255'],
            'feature' => ['required', 'string', 'max:255'],
            'laporan_testing' => ['required', 'string'],
            'bukti' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,webp,gif,mp4,webm,mov',
                'max:20480',
            ],
            'level' => ['required', Rule::in(self::LEVELS)],
            'priority' => ['required', Rule::in(self::PRIORITIES)],
            'deadline' => ['nullable', 'date'],
        ]);

        $projectId = $validated['project_id'] ?? null;

        if ($projectId !== null) {
            $project = Project::findOrFail($projectId);
            $order = $request->route('order');
            $order = $order instanceof Order ? $order : null;
            $projectTidakBerubah = $order !== null
                && (int) $order->project_id === (int) $projectId;

            // Project tertutup tidak dapat dipilih untuk Order baru / yang dipindah.
            if (! $projectTidakBerubah && $project->isClosed()) {
                throw ValidationException::withMessages([
                    'project_id' => 'Project yang sudah ditutup tidak dapat dipilih untuk Order.',
                ]);
            }

            // Project yang dipilih harus milik PT yang sama dengan PT Order,
            // termasuk Project Klien Baru yang terikat pada PT dari Notes.
            if ((int) $project->testing_company_id !== (int) $validated['testing_company_id']) {
                throw ValidationException::withMessages([
                    'testing_company_id' => 'Project harus milik PT yang sama dengan Perusahaan.',
                ]);
            }
        }

        return $validated;
    }

    /**
     * Pilihan dropdown Project pada form Order: hanya Project terbuka,
     * ditambah Project tertutup yang sedang terpasang di Order ini.
     * Metadata PT dan kategori dipakai untuk menyaring pilihan di form.
     *
     * @return array<int, array{label: string, company_id: int|null, klien_baru: bool}>
     */
    private function projectOptions(?Order $order = null): array
    {
        $currentProjectId = $order?->project_id;

        return Project::query()
            ->with('testingCompany')
            ->where(function ($query) use ($currentProjectId): void {
                $query->where('status', Project::STATUS_TERBUKA);

                if ($currentProjectId !== null) {
                    $query->orWhere('id', $currentProjectId);
                }
            })
            ->orderBy('no_project')
            ->get()
            ->mapWithKeys(fn (Project $project): array => [
                $project->id => [
                    'label' => $project->displayLabel().($project->isClosed() ? ' (Tertutup)' : ''),
                    'company_id' => $project->testing_company_id,
                    'klien_baru' => $project->kategori_pt === Project::KATEGORI_KLIEN_BARU,
                ],
            ])
            ->all();
    }

    /**
     * Ganti bukti temuan tester dengan file yang diunggah PM.
     */
    private function simpanBuktiTester(Request $request, Testing $testing): void
    {
        if ($testing->bukti) {
            Storage::disk('public')->delete($testing->bukti);
        }

        $testing->update([
            'bukti' => $request->file('bukti')->store('bukti-testing', 'public'),
        ]);
    }

    /**
     * Simpan lampiran bukti yang diunggah PM ke disk public.
     */
    private function simpanBukti(Request $request): ?string
    {
        if (! $request->hasFile('bukti')) {
            return null;
        }

        return $request->file('bukti')
            ->store('order-bukti', 'public');
    }

    private function programmers()
    {
        return User::query()
            ->where('role', 'programmer')
            ->orderBy('name')
            ->get();
    }

    /**
     * Semua pengguna role PM, untuk filter "Dibuat oleh PM" di daftar order.
     */
    private function pms()
    {
        return User::query()
            ->where('role', 'pembimbing')
            ->orderBy('name')
            ->get();
    }
}
