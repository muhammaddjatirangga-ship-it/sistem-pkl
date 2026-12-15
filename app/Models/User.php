<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'username', 'password', 'role', 'kelompok'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function ordersCreated(): HasMany
    {
        return $this->hasMany(Order::class, 'created_by');
    }

    public function ordersAssigned(): HasMany
    {
        return $this->hasMany(Order::class, 'assigned_programmer_id');
    }

    public function orderComments(): HasMany
    {
        return $this->hasMany(OrderComment::class);
    }

    /**
     * Jumlah data milik user per jenis. Dipakai untuk mencegah ganti role atau
     * hapus akun yang membuat data tersebut hilang atau menggantung.
     *
     * @return array<string, int>
     */
    public function relatedDataCounts(): array
    {
        $counts = [
            'temuan' => Testing::where('user_id', $this->id)->count(),
            'temuan yang disetujui' => Testing::where('approved_by', $this->id)->count(),
            'order yang dibuat' => Order::where('created_by', $this->id)->count(),
            'order yang di-assign' => Order::where('assigned_programmer_id', $this->id)->count(),
            'penugasan order' => OrderAssignment::where('programmer_id', $this->id)->count(),
            'penugasan order sebelumnya' => OrderAssignment::where('previous_programmer_id', $this->id)->count(),
            'penugasan order oleh' => OrderAssignment::where('assigned_by', $this->id)->count(),
            'komentar order' => OrderComment::where('user_id', $this->id)->count(),
            'komentar temuan' => TestingComment::where('user_id', $this->id)->count(),
            'progress order' => OrderProgressLog::where('user_id', $this->id)->count(),
            'laporan harian' => Laporan::where('user_id', $this->id)->count(),
            'catatan pembimbing' => CatatanPembimbing::where('pembimbing_id', $this->id)->count(),
            'saran perbaikan' => SaranPerbaikan::where('user_id', $this->id)->count(),
            'review saran perbaikan' => SaranPerbaikan::where('reviewed_by', $this->id)->count(),
            'catatan saran perbaikan' => CatatanSaran::where('pembimbing_id', $this->id)->count(),
            'agenda weekly meeting' => WeeklyMeeting::where('programmer_id', $this->id)->count(),
            'weekly meeting yang dibuat' => WeeklyMeeting::where('created_by', $this->id)->count(),
        ];

        return array_filter($counts, fn (int $jumlah): bool => $jumlah > 0);
    }

    /**
     * Role admin adalah super admin yang dapat mengakses seluruh halaman.
     */
    public function isSuperAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function roleLabel(): string
    {
        return match ($this->role) {
            'pembimbing' => 'PM',
            'programmer' => 'Programmer',
            'admin' => 'Super Admin',
            default => 'Tester',
        };
    }
}
