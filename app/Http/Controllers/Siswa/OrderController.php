<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderComment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Detail order untuk Tester pelapor, termasuk forum diskusi.
     */
    public function show(Order $order): View
    {
        $this->pastikanPelapor($order);

        $order->load([
            'project',
            'testingCompany',
            'programmer',
            'creator',
            'testing.user',
            'comments.user',
            'progressLogs.user',
            'weeklyMeetings',
            'histories.user',
        ]);

        return view('orders.show', [
            'order' => $order,
            'backRoute' => route('siswa.testing.show', $order->testing_id),
            'forumRoute' => route('siswa.orders.forum.store', $order),
            'statusRoute' => null,
            'editRoute' => null,
            'canAttach' => true,
        ]);
    }

    /**
     * Kirim pesan forum sebagai Tester pelapor.
     */
    public function storeComment(Request $request, Order $order): RedirectResponse
    {
        $this->pastikanPelapor($order);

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
            ->route('siswa.orders.show', $order)
            ->with('success', 'Pesan forum berhasil dikirim.');
    }

    /**
     * Hanya Tester pembuat temuan asal order yang boleh mengakses.
     */
    private function pastikanPelapor(Order $order): void
    {
        $order->loadMissing('testing');

        abort_unless(
            $order->testing !== null && $order->testing->user_id === Auth::id(),
            403
        );
    }
}
