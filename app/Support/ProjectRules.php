<?php

namespace App\Support;

use App\Models\Project;
use App\Models\TestingCompany;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ProjectRules
{
    /**
     * Validasi data Project untuk buat dan ubah.
     *
     * Current PT wajib memilih PT terdaftar. Klien Baru memakai nama PT di Notes
     * yang otomatis dicari atau dibuat sebagai data Perusahaan.
     *
     * @return array<string, mixed>
     */
    public static function validate(Request $request): array
    {
        $validated = $request->validate([
            'nama_project' => ['required', 'string', 'max:255'],
            'kategori_pt' => ['required', Rule::in(array_keys(Project::kategoriOptions()))],
            'testing_company_id' => [
                'nullable',
                'required_if:kategori_pt,'.Project::KATEGORI_PT_LAMA,
                'exists:testing_companies,id',
            ],
            'tanggal_start' => ['required', 'date_format:Y-m-d'],
            'deadline' => ['required', 'date_format:Y-m-d', 'after_or_equal:tanggal_start'],
            'notes' => [
                'nullable',
                'required_if:kategori_pt,'.Project::KATEGORI_KLIEN_BARU,
                'string',
                'max:2000',
            ],
        ], [
            'tanggal_start.date_format' => 'Tanggal mulai harus memakai format YYYY-MM-DD.',
            'deadline.date_format' => 'Deadline harus memakai format YYYY-MM-DD.',
            'testing_company_id.required_if' => 'PT wajib dipilih untuk kategori Current PT.',
            'notes.required_if' => 'Tulis nama calon klien di Notes untuk kategori Klien Baru.',
        ]);

        if ($validated['kategori_pt'] === Project::KATEGORI_KLIEN_BARU) {
            $namaPt = trim((string) $validated['notes']);

            if (mb_strlen($namaPt) > 255) {
                throw ValidationException::withMessages([
                    'notes' => 'Nama PT di Notes maksimal 255 karakter.',
                ]);
            }

            $company = TestingCompany::findOrCreateByNamaPt($namaPt);
            $validated['testing_company_id'] = $company->id;
        }

        return $validated;
    }
}
