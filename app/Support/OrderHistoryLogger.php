<?php

namespace App\Support;

use App\Models\Order;
use App\Models\OrderProgressLog;
use App\Models\Project;
use App\Models\TestingCompany;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

/**
 * Mencatat perubahan order ke tabel order_histories.
 *
 * Dipakai otomatis lewat event model Order, sehingga perubahan yang berasal
 * dari detail order, weekly meeting, maupun proses lain ikut tercatat.
 */
class OrderHistoryLogger
{
    /**
     * Kolom order yang perubahannya dicatat sebagai riwayat.
     *
     * @var array<string, string>
     */
    private const TRACKED_FIELDS = [
        'status' => 'Status order',
        'weekly_meeting_status' => 'Status weekly meeting',
        'assigned_programmer_id' => 'Programmer',
        'project_id' => 'Project',
        'testing_company_id' => 'PT / Perusahaan',
        'deadline' => 'Deadline',
        'modul' => 'Modul',
        'feature' => 'Feature',
        'level' => 'Level',
        'priority' => 'Priority',
        'laporan_testing' => 'Laporan testing',
        'approved_at' => 'Persetujuan order',
        'bukti' => 'Bukti order',
    ];

    public static function created(Order $order): void
    {
        $order->histories()->create([
            'user_id' => Auth::id() ?? $order->created_by,
            'type' => 'created',
            'description' => 'Order dibuat.',
        ]);
    }

    public static function updated(Order $order): void
    {
        $changes = $order->getChanges();

        foreach (self::TRACKED_FIELDS as $field => $label) {
            if (! array_key_exists($field, $changes)) {
                continue;
            }

            $oldValue = self::formatValue($field, $order->getOriginal($field));
            $newValue = self::formatValue($field, $order->getAttribute($field));

            if ($oldValue === $newValue) {
                continue;
            }

            $agendaDate = $field === 'weekly_meeting_status'
                ? self::latestAgendaDate($order)
                : null;

            $order->histories()->create([
                'user_id' => Auth::id(),
                'type' => self::typeFor($field),
                'field' => $field,
                'old_value' => $oldValue,
                'new_value' => $newValue,
                'description' => self::descriptionFor($field, $label, $newValue, $agendaDate),
            ]);
        }
    }

    /**
     * Catat satu baris riwayat saat progress order diperbarui.
     */
    public static function progressLogged(OrderProgressLog $log): void
    {
        $order = $log->order;

        // Perubahan status tanpa catatan / lampiran sudah tercatat sebagai
        // riwayat status order, jadi tidak perlu baris progress terpisah.
        if ($order === null || (! filled($log->catatan) && ! filled($log->attachment))) {
            return;
        }

        $statusLabel = Order::statusLabelFor($log->status);
        $description = 'Progress diperbarui menjadi '.$statusLabel.'.';

        if (filled($log->catatan)) {
            $description .= ' '.Str::limit(Str::squish((string) $log->catatan), 160);
        }

        if (filled($log->attachment)) {
            $description .= ' Lampiran bukti ditambahkan.';
        }

        $order->histories()->create([
            'user_id' => $log->user_id ?? Auth::id(),
            'type' => 'progress',
            'field' => 'status',
            'old_value' => null,
            'new_value' => $statusLabel,
            'description' => $description,
            'created_at' => $log->created_at,
            'updated_at' => $log->created_at,
        ]);
    }

    private static function typeFor(string $field): string
    {
        return match ($field) {
            'status' => 'status',
            'weekly_meeting_status' => 'weekly_status',
            'assigned_programmer_id' => 'programmer',
            'testing_company_id' => 'company',
            'deadline' => 'deadline',
            'approved_at' => 'approval',
            'bukti' => 'bukti',
            default => 'detail',
        };
    }

    private static function formatValue(string $field, mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        return match ($field) {
            'status' => Order::statusLabelFor((string) $value),
            'weekly_meeting_status' => Order::weeklyStatusLabelFor((string) $value),
            'assigned_programmer_id' => self::userName((int) $value),
            'project_id' => self::projectName((int) $value),
            'testing_company_id' => self::companyName((int) $value),
            'deadline' => Carbon::parse((string) $value)->format('d/m/Y'),
            'approved_at' => Carbon::parse((string) $value)->format('d/m/Y H:i'),
            'bukti' => basename((string) $value),
            default => (string) $value,
        };
    }

    private static function userName(int $userId): ?string
    {
        return User::query()->whereKey($userId)->value('name');
    }

    private static function companyName(int $companyId): ?string
    {
        return TestingCompany::query()->whereKey($companyId)->value('nama_pt');
    }

    private static function projectName(int $projectId): ?string
    {
        $project = Project::query()->whereKey($projectId)->first(['no_project', 'nama_project']);

        return $project?->displayLabel();
    }

    /**
     * Tanggal agenda terbaru yang memuat order ini, untuk konteks riwayat weekly.
     */
    private static function latestAgendaDate(Order $order): ?string
    {
        return $order->weeklyMeetings()
            ->orderByDesc('weekly_meetings.agenda_date')
            ->orderByDesc('weekly_meetings.id')
            ->first()
            ?->agenda_date
            ?->format('d/m/Y');
    }

    private static function descriptionFor(
        string $field,
        string $label,
        ?string $newValue,
        ?string $agendaDate = null,
    ): string {
        return match ($field) {
            'status' => 'Status pengerjaan diperbarui menjadi '.($newValue ?? 'Ongoing').'.',
            'weekly_meeting_status' => $agendaDate === null
                ? 'Status weekly meeting diperbarui menjadi '.($newValue ?? 'Belum Dibahas').'.'
                : 'Status weekly meeting pada agenda '.$agendaDate.' diperbarui menjadi '.($newValue ?? 'Belum Dibahas').'.',
            'assigned_programmer_id' => $newValue === null
                ? 'Order dilepas dari programmer.'
                : 'Order ditugaskan ke '.$newValue.'.',
            'project_id' => $newValue === null
                ? 'Project order dilepas.'
                : 'Project order diubah menjadi '.$newValue.'.',
            'testing_company_id' => $newValue === null
                ? 'PT order dihapus.'
                : 'PT order diubah menjadi '.$newValue.'.',
            'deadline' => $newValue === null
                ? 'Deadline order dihapus.'
                : 'Deadline order diubah menjadi '.$newValue.'.',
            'approved_at' => $newValue === null
                ? 'Persetujuan order dibatalkan.'
                : 'Order disetujui pada '.$newValue.'.',
            'bukti' => $newValue === null
                ? 'Bukti order dihapus.'
                : 'Bukti order diganti menjadi '.$newValue.'.',
            default => $label.' diperbarui.',
        };
    }
}
