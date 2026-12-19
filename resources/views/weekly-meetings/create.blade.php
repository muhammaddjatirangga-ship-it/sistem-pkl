@extends('layouts.workflow')

@section('title', 'Buat Agenda Baru')

@php $active = 'weekly'; @endphp

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="mb-4">
            <a href="{{ \App\Support\ListPagination::url('pembimbing.weekly.index') }}"
                class="text-xs font-semibold text-blue-600 hover:text-blue-800">&larr; Kembali ke weekly meeting</a>

            <p class="text-sm text-slate-500 mt-1">
                Satu programmer hanya boleh punya satu agenda pada tanggal yang sama.
            </p>
        </div>

        <form action="{{ route('pembimbing.weekly.store') }}" method="POST"
            class="bg-white border border-slate-200 rounded-xl shadow-sm p-5 sm:p-6 space-y-5">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="agenda_date" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Tanggal Agenda <span class="text-red-500">*</span>
                    </label>

                    <input type="date" id="agenda_date" name="agenda_date" required
                        value="{{ old('agenda_date', now()->toDateString()) }}"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500">

                    @error('agenda_date')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="programmer_id" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Programmer <span class="text-red-500">*</span>
                    </label>

                    <select id="programmer_id" name="programmer_id" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Pilih Programmer</option>

                        @foreach ($programmers as $programmer)
                            <option value="{{ $programmer->id }}"
                                {{ (string) old('programmer_id') === (string) $programmer->id ? 'selected' : '' }}>
                                {{ $programmer->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('programmer_id')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2 pt-1">
                <button type="submit"
                    class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-xs font-semibold text-white hover:bg-blue-700 transition">
                    Simpan Agenda
                </button>

                <a href="{{ \App\Support\ListPagination::url('pembimbing.weekly.index') }}"
                    class="inline-flex items-center justify-center rounded-lg border border-slate-300 px-4 py-2.5 text-xs font-semibold text-slate-600 hover:bg-slate-50 transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
