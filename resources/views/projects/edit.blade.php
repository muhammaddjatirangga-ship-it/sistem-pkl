@extends('layouts.workflow')

@section('title', 'Edit Project')

@php
    $active = 'project';
    $routePrefix = $routePrefix ?? 'pembimbing';
    $fromIndex = $fromIndex ?? false;
    $backUrl = $fromIndex
        ? \App\Support\ListPagination::url($routePrefix.'.projects.index')
        : route($routePrefix.'.projects.show', $project);
    $backLabel = $fromIndex ? 'Kembali ke daftar project' : 'Kembali ke detail project';
@endphp

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="mb-4">
            <a href="{{ $backUrl }}"
                class="text-xs font-semibold text-blue-600 hover:text-blue-800">&larr; {{ $backLabel }}</a>

            <p class="text-sm text-slate-500 mt-1">Nomor project: <strong>{{ $project->no_project }}</strong></p>
        </div>

        <form action="{{ route($routePrefix.'.projects.update', $project) }}" method="POST"
            class="bg-white border border-slate-200 rounded-xl shadow-sm p-5 sm:p-6 space-y-5">
            @csrf
            @method('PUT')

            @if ($fromIndex)
                <input type="hidden" name="return_to" value="daftar">
            @endif

            @include('projects.partials.form', ['project' => $project])

            <div class="flex flex-col-reverse sm:flex-row justify-end gap-2 pt-2 border-t border-slate-100">
                <a href="{{ $backUrl }}"
                    class="px-4 py-2.5 rounded-lg border border-slate-300 text-slate-700 text-sm font-semibold text-center hover:bg-slate-50">
                    Kembali
                </a>

                <button type="submit"
                    class="px-4 py-2.5 rounded-lg bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
@endsection
