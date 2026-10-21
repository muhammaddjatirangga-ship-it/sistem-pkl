@extends('layouts.workflow')

@section('title', $order ? 'Lihat Order' : 'Buat Order')

@php $active = 'orders'; @endphp

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="mb-4">
            <a href="{{ route('pembimbing.orders.index') }}"
                class="text-xs font-semibold text-blue-600 hover:text-blue-800">&larr; Kembali ke daftar order</a>

            <h1 class="text-xl font-bold text-slate-900 mt-2">{{ $order ? 'Lihat Order' : 'Buat Order' }}</h1>
            @if ($order)
                <p class="text-sm text-slate-500 mt-1">Nomor order: <strong>{{ $order->no_order }}</strong></p>
            @else
                <p class="text-sm text-slate-500 mt-1">
                    Nomor order dibuat otomatis dengan format <strong>SINGKATANPT-TANGGAL-URUTAN</strong>.
                </p>
            @endif
        </div>

        @if ($order)
            <div class="mb-4 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700">
                Menampilkan data order <strong>{{ $order->no_order }}</strong>
                dari temuan <strong>{{ $testing?->tester_name ?? '-' }}</strong>
                ({{ $testing?->testingCompany->nama_pt ?? $order->testingCompany->nama_pt ?? '-' }}).
                Silakan sesuaikan lalu simpan perubahan.
            </div>
        @elseif ($testing)
            <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                Order dibuat dari temuan <strong>{{ $testing->tester_name }}</strong>
                ({{ $testing->testingCompany->nama_pt ?? '-' }}).
                Data sudah terisi, silakan sesuaikan sebelum disimpan.
            </div>
        @endif

        <form action="{{ $order ? route('pembimbing.orders.update', $order) : route('pembimbing.orders.store') }}"
            method="POST" class="bg-white border border-slate-200 rounded-xl shadow-sm p-5 sm:p-6 space-y-5">
            @csrf

            @if ($order)
                @method('PUT')
            @elseif ($testing)
                <input type="hidden" name="testing_id" value="{{ $testing->id }}">
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="testing_company_id" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Perusahaan
                    </label>

                    <select id="testing_company_id" name="testing_company_id" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Pilih PT</option>
                        @foreach ($companies as $company)
                            <option value="{{ $company->id }}"
                                {{ (string) old('testing_company_id', $order?->testing_company_id ?? $testing->testing_company_id ?? '') === (string) $company->id ? 'selected' : '' }}>
                                {{ $company->nama_pt }} ({{ strtoupper($company->singkatan) }})
                            </option>
                        @endforeach
                    </select>

                    @error('testing_company_id')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="assigned_programmer_id" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Assign Programmer
                    </label>

                    <select id="assigned_programmer_id" name="assigned_programmer_id"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Belum di-assign</option>
                        @foreach ($programmers as $programmer)
                            <option value="{{ $programmer->id }}"
                                {{ (string) old('assigned_programmer_id', $order?->assigned_programmer_id) === (string) $programmer->id ? 'selected' : '' }}>
                                {{ $programmer->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('assigned_programmer_id')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="modul" class="block text-sm font-semibold text-slate-700 mb-1.5">Modul</label>

                    <input type="text" id="modul" name="modul" list="daftar-modul" required
                        value="{{ old('modul', $order?->modul ?? $testing->modul ?? '') }}" placeholder="Contoh: Document BC"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500">

                    <datalist id="daftar-modul">
                        @foreach ($moduls as $modul)
                            <option value="{{ $modul }}"></option>
                        @endforeach
                    </datalist>

                    <p class="text-[11px] text-slate-500 mt-1">
                        Modul baru bisa ditambahkan dari halaman Temuan Tester.
                    </p>

                    @error('modul')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="feature" class="block text-sm font-semibold text-slate-700 mb-1.5">Feature</label>

                    <select id="feature" name="feature" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500">
                        @foreach ($features as $feature)
                            <option value="{{ $feature }}"
                                {{ old('feature', $order?->feature ?? $testing->feature ?? '') === $feature ? 'selected' : '' }}>
                                {{ $feature }}
                            </option>
                        @endforeach
                    </select>

                    @error('feature')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="level" class="block text-sm font-semibold text-slate-700 mb-1.5">Level</label>

                    <select id="level" name="level" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Pilih Level</option>
                        @foreach ($levels as $level)
                            <option value="{{ $level }}"
                                {{ old('level', $order?->level ?? $testing->level ?? '') === $level ? 'selected' : '' }}>
                                {{ $level }}
                            </option>
                        @endforeach
                    </select>

                    @error('level')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="priority" class="block text-sm font-semibold text-slate-700 mb-1.5">Priority</label>

                    <select id="priority" name="priority" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Pilih Priority</option>
                        @foreach ($priorities as $priority)
                            <option value="{{ $priority }}"
                                {{ old('priority', $order?->priority ?? $testing->priority ?? '') === $priority ? 'selected' : '' }}>
                                {{ $priority }}
                            </option>
                        @endforeach
                    </select>

                    @error('priority')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="laporan_testing" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Penjelasan
                    </label>

                    <textarea id="laporan_testing" name="laporan_testing" rows="5" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500">{{ old('laporan_testing', $order?->laporan_testing ?? $testing->laporan_testing ?? '') }}</textarea>

                    @error('laporan_testing')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="deadline" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Deadline Order
                    </label>

                    <input type="date" id="deadline" name="deadline"
                        value="{{ old('deadline', $order?->deadline?->format('Y-m-d') ?? now()->addWeek()->format('Y-m-d')) }}"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500">

                    @error('deadline')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex flex-col-reverse sm:flex-row justify-end gap-2 pt-2 border-t border-slate-100">
                <a href="{{ $order ? route('pembimbing.orders.index') : ($testing ? route('pembimbing.temuan.index') : route('pembimbing.orders.index')) }}"
                    class="px-4 py-2.5 rounded-lg border border-slate-300 text-slate-700 text-sm font-semibold text-center hover:bg-slate-50">
                    {{ $order ? 'Kembali' : 'Batal' }}
                </a>

                <button type="submit"
                    class="px-4 py-2.5 rounded-lg bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700">
                    {{ $order ? 'Simpan Perubahan' : 'Simpan Order' }}
                </button>
            </div>
        </form>
    </div>
@endsection
