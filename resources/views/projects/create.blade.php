@extends('layouts.workflow')

@section('title', 'Buat Project')

@php
    $active = 'project';
    $routePrefix = $routePrefix ?? 'siswa';
@endphp

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="mb-4">
            <a href="{{ \App\Support\ListPagination::url($routePrefix.'.projects.index') }}"
                class="text-xs font-semibold text-blue-600 hover:text-blue-800">&larr; Kembali ke daftar project</a>

            <p class="text-sm text-slate-500 mt-1">
                Nomor project dibuat otomatis dengan format <strong>PRJ-001</strong>.
            </p>
        </div>

        <form action="{{ route($routePrefix.'.projects.store') }}" method="POST"
            class="bg-white border border-slate-200 rounded-xl shadow-sm p-5 sm:p-6 space-y-5">
            @csrf

            @include('projects.partials.form', ['project' => null])

            <div class="flex flex-col-reverse sm:flex-row justify-end gap-2 pt-2 border-t border-slate-100">
                <a href="{{ \App\Support\ListPagination::url($routePrefix.'.projects.index') }}"
                    class="px-4 py-2.5 rounded-lg border border-slate-300 text-slate-700 text-sm font-semibold text-center hover:bg-slate-50">
                    Batal
                </a>

                <button type="submit"
                    class="px-4 py-2.5 rounded-lg bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700">
                    Simpan Project
                </button>
            </div>
        </form>
    </div>
@endsection
