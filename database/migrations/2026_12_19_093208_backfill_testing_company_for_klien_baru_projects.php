<?php

use App\Models\Project;
use App\Models\TestingCompany;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Backfill relasi PT untuk Project Klien Baru lama dari kolom Notes.
     */
    public function up(): void
    {
        Project::query()
            ->where('kategori_pt', Project::KATEGORI_KLIEN_BARU)
            ->whereNull('testing_company_id')
            ->whereNotNull('notes')
            ->orderBy('id')
            ->each(function (Project $project): void {
                $namaPt = trim((string) $project->notes);

                if ($namaPt === '') {
                    return;
                }

                $company = TestingCompany::findOrCreateByNamaPt($namaPt);
                $project->forceFill(['testing_company_id' => $company->id])->saveQuietly();
            });
    }

    /**
     * Relasi PT yang sudah dibuat tidak dihapus karena dapat dipakai Project atau Order lain.
     */
    public function down(): void
    {
        //
    }
};
