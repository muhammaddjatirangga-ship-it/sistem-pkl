@props([
    'active' => 'bug',
    'bugUrl' => null,
    'requestUrl' => null,
    'title' => 'Jenis Data',
    'subtitle' => null,
    'bugLabel' => 'Bug',
    'requestLabel' => 'Req / Saran',
])

{{--
    Filter "Jenis Data" untuk menu gabungan Bug / Request.

    Pemakaian:
        <x-jenis-filter active="bug" />       -> di halaman daftar Bug (Tester)
        <x-jenis-filter active="request" />   -> di halaman daftar Req / Saran (Saran Perbaikan)

    Untuk role lain (PM / Programmer), kirim URL daftar datanya masing-masing:
        <x-jenis-filter active="bug"
            :bug-url="route('programmer.orders.index', ['jenis' => 'bug'])"
            :request-url="route('programmer.orders.index', ['jenis' => 'saran'])" />

    Memilih salah satu pilihan akan membuka daftar datanya.
    CSS ditulis di sini supaya tampil tanpa perlu npm run build.
--}}

@php
    $bugUrl = $bugUrl ?? route('siswa.testing.index');
    $requestUrl = $requestUrl ?? route('siswa.saran.index');
    $subtitle = $subtitle ?? 'Pilih Bug untuk temuan hasil testing, atau Req / Saran untuk saran perbaikan.';
@endphp

@once
    <style>
        .jf-card { display: flex; flex-wrap: wrap; align-items: center; gap: .75rem 1rem; padding: .75rem 1.25rem; margin-bottom: 1.25rem; background: #fff; border: 1px solid #e2e8f0; border-radius: 1rem; box-shadow: 0 1px 2px rgba(15, 23, 42, .05); }
        .jf-title { margin: 0; font-size: .875rem; font-weight: 700; color: #0f172a; }
        .jf-sub { margin: 2px 0 0; font-size: .75rem; color: #64748b; }
        .jf-pick { margin-left: auto; display: flex; align-items: center; gap: .6rem; }
        .jf-label { font-size: .75rem; font-weight: 600; color: #475569; }
        .jf-select { height: 2.25rem; min-width: 11rem; padding: 0 2rem 0 .8rem; font-size: .8125rem; font-weight: 600; color: #1e3a8a; background-color: #eff6ff; border: 1px solid #bfdbfe; border-radius: .6rem; cursor: pointer; outline: none; -webkit-appearance: none; -moz-appearance: none; appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%231e3a8a' stroke-width='3' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
            background-repeat: no-repeat; background-position: right .65rem center; background-size: 12px; transition: border-color .15s, box-shadow .15s; }
        .jf-select:hover { border-color: #60a5fa; }
        .jf-select:focus { border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59, 130, 246, .2); }
        @media (max-width: 640px) { .jf-pick { margin-left: 0; width: 100%; } .jf-select { flex: 1; } }
    </style>
@endonce

<div class="jf-card">

    <div>
        <p class="jf-title">{{ $title }}</p>
        <p class="jf-sub">{{ $subtitle }}</p>
    </div>

    <div class="jf-pick">
        <label for="jf-select" class="jf-label">Tampilkan</label>

        <select id="jf-select" class="jf-select" onchange="if (this.value) window.location.href = this.value">
            <option value="{{ $bugUrl }}" @selected($active === 'bug')>{{ $bugLabel }}</option>
            <option value="{{ $requestUrl }}" @selected($active === 'request')>{{ $requestLabel }}</option>
        </select>
    </div>

</div>
