<?php

namespace App\Http\Controllers\Pembimbing;

use App\Http\Controllers\Controller;
use App\Models\Testing;
use App\Models\TestingCompany;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TemuanController extends Controller
{
    /**
     * Daftar temuan tester yang menunggu persetujuan PM.
     */
    public function index(Request $request): View
    {
        $perPage = (int) $request->query('show', 5);

        if (! in_array($perPage, [5, 10, 15, 25, 50, 100], true)) {
            $perPage = 5;
        }

        $query = Testing::query()
            ->with(['user', 'testingCompany', 'order', 'approver'])
            ->whereHas('user', function ($userQuery) {
                $userQuery->where('role', 'siswa');
            });

        if ($request->filled('status')) {
            $query->where('approval_status', $request->string('status'));
        }

        if ($request->filled('company')) {
            $query->where('testing_company_id', $request->integer('company'));
        }

        if ($request->filled('cari')) {
            $cari = $request->string('cari');

            $query->where(function ($subQuery) use ($cari) {
                $subQuery->where('modul', 'like', "%{$cari}%")
                    ->orWhere('feature', 'like', "%{$cari}%")
                    ->orWhere('laporan_testing', 'like', "%{$cari}%")
                    ->orWhere('tester_name', 'like', "%{$cari}%");
            });
        }

        $testings = $query
            ->latest('date_found')
            ->latest('id')
            ->paginate($perPage)
            ->withQueryString();

        return view('pembimbing.temuan.index', [
            'testings' => $testings,
            'perPage' => $perPage,
            'companies' => TestingCompany::orderBy('nama_pt')->get(),
            'statusFilter' => $request->input('status', ''),
            'companyFilter' => $request->input('company', ''),
            'cari' => $request->input('cari', ''),
        ]);
    }

    /**
     * Approve temuan tester lalu arahkan PM ke form order yang sudah terisi.
     */
    public function approve(Testing $testing): RedirectResponse
    {
        $this->pastikanTemuanTester($testing);

        if ($testing->order) {
            return redirect()
                ->route('pembimbing.orders.show', $testing->order)
                ->with('error', 'Temuan ini sudah memiliki order.');
        }

        $testing->update([
            'approval_status' => Testing::APPROVAL_APPROVED,
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);

        return redirect()
            ->route('pembimbing.orders.create', ['testing' => $testing->id])
            ->with('success', 'Temuan disetujui. Lengkapi data order di bawah ini.');
    }

    /**
     * Tolak temuan tester.
     */
    public function reject(Testing $testing): RedirectResponse
    {
        $this->pastikanTemuanTester($testing);

        if ($testing->order) {
            return back()->with('error', 'Temuan ini sudah menjadi order dan tidak dapat ditolak.');
        }

        $testing->update([
            'approval_status' => Testing::APPROVAL_REJECTED,
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);

        return back()->with('success', 'Temuan tester ditolak.');
    }

    /**
     * Kembalikan temuan yang ditolak ke status menunggu persetujuan.
     */
    public function reopen(Testing $testing): RedirectResponse
    {
        $this->pastikanTemuanTester($testing);

        if ($testing->order) {
            return back()->with('error', 'Temuan ini sudah menjadi order.');
        }

        $testing->update([
            'approval_status' => Testing::APPROVAL_PENDING,
            'approved_by' => null,
            'approved_at' => null,
        ]);

        return back()->with('success', 'Temuan dikembalikan ke daftar tunggu persetujuan.');
    }

    private function pastikanTemuanTester(Testing $testing): void
    {
        abort_unless(
            $testing->user !== null && $testing->user->role === 'siswa',
            404
        );
    }
}
