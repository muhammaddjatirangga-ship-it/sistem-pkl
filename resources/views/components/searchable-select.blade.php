@props([
    'name',
    'label',
    'options' => [],
    'selected' => '',
    'placeholder' => 'Pilih',
    'searchPlaceholder' => 'Cari...',
    'required' => false,
    'requiredMessage' => null,
    'showLabel' => true,
    'emptyMessage' => null,
    'id' => null,
])

@php
    $id = $id ?? 'pilih-'.$name;
    $selected = (string) $selected;
    $requiredMessage = $requiredMessage ?? $label.' wajib dipilih.';

    // Opsi boleh berupa teks saja, atau array berisi label dan aside (HTML tambahan per baris).
    $daftarOpsi = [];

    foreach ($options as $value => $option) {
        $daftarOpsi[] = [
            'value' => (string) $value,
            'label' => is_array($option) ? ($option['label'] ?? $value) : $option,
            'aside' => is_array($option) ? ($option['aside'] ?? null) : null,
        ];
    }

    // Nilai terpilih yang tidak ada di daftar (mis. modul sudah dihapus) tetap ditampilkan apa adanya.
    $selectedLabel = $selected !== '' ? $selected : null;

    foreach ($daftarOpsi as $option) {
        if ($selected !== '' && $option['value'] === $selected) {
            $selectedLabel = $option['label'];

            break;
        }
    }
@endphp

@once
    @push('styles')
        <style>
            [data-search-select-popup] li[hidden] {
                display: none;
            }
        </style>
    @endpush
@endonce

<div>
    @if ($showLabel)
        <label for="{{ $id }}" class="block text-sm font-semibold text-slate-700 mb-1.5">{{ $label }}@if ($required) <span class="text-red-500">*</span>@endif</label>
    @endif

    <div class="relative" data-search-select>
        <input type="hidden" name="{{ $name }}" id="{{ $id }}-value" value="{{ $selected }}"
            @if ($required) data-required="true" @endif>

        <button type="button" id="{{ $id }}" aria-haspopup="listbox" aria-expanded="false"
            aria-controls="{{ $id }}-options" data-search-select-toggle
            class="flex w-full items-center justify-between gap-2 rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-left text-sm focus:border-blue-500 focus:ring-blue-500">
            <span data-search-select-label class="{{ $selectedLabel ? 'text-slate-900' : 'text-slate-400' }}">
                {{ $selectedLabel ?: $placeholder }}
            </span>

            <span class="text-[10px] text-slate-500">&#9662;</span>
        </button>

        <div id="{{ $id }}-options" hidden data-search-select-popup
            class="absolute z-20 mt-1.5 w-full overflow-hidden rounded-lg border border-slate-200 bg-white shadow-lg">
            <input type="text" id="{{ $id }}-search" data-search-select-search placeholder="{{ $searchPlaceholder }}"
                autocomplete="off" aria-label="{{ $searchPlaceholder }}"
                class="w-full border-0 border-b border-slate-200 px-3 py-2 text-sm focus:border-blue-500 focus:ring-0">

            <ul role="listbox" aria-label="{{ $label }}" class="max-h-56 overflow-y-auto py-1">
                @if ($daftarOpsi === [] && $emptyMessage)
                    <li class="px-3 py-2 text-sm text-slate-500">{{ $emptyMessage }}</li>
                @endif

                @foreach ($daftarOpsi as $option)
                    <li data-label="{{ $option['label'] }}">
                        <div class="flex items-center gap-2 px-1 py-0.5">
                            <button type="button" role="option" data-search-select-option
                                data-value="{{ $option['value'] }}" data-label="{{ $option['label'] }}"
                                class="flex-1 rounded-md px-2 py-1.5 text-left text-sm text-slate-700 hover:bg-blue-50 hover:text-blue-700">
                                {{ $option['label'] }}
                            </button>

                            {!! $option['aside'] !!}
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    @if ($required)
        <p class="text-xs text-red-600 mt-1" data-search-select-error hidden>{{ $requiredMessage }}</p>
    @endif

    @error($name)
        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
    @enderror
</div>

@once
    <script>
        (function() {
            function semuaPilihan() {
                return document.querySelectorAll('[data-search-select]');
            }

            function tutup(select) {
                const popup = select.querySelector('[data-search-select-popup]');
                const toggle = select.querySelector('[data-search-select-toggle]');
                const search = select.querySelector('[data-search-select-search]');

                popup?.setAttribute('hidden', '');
                toggle?.setAttribute('aria-expanded', 'false');

                if (search) {
                    search.value = '';
                }

                select.querySelectorAll('[data-search-select-popup] li').forEach(function(item) {
                    item.removeAttribute('hidden');
                });
            }

            function buka(select) {
                const popup = select.querySelector('[data-search-select-popup]');
                const toggle = select.querySelector('[data-search-select-toggle]');
                const search = select.querySelector('[data-search-select-search]');

                semuaPilihan().forEach(function(lain) {
                    if (lain !== select) {
                        tutup(lain);
                    }
                });

                popup?.removeAttribute('hidden');
                toggle?.setAttribute('aria-expanded', 'true');
                search?.focus();
            }

            function saring(select, kataKunci) {
                select.querySelectorAll('[data-search-select-popup] li').forEach(function(item) {
                    const label = (item.dataset.label ?? '').toLowerCase();

                    item.toggleAttribute('hidden', kataKunci !== '' && !label.includes(kataKunci));
                });
            }

            function inisialisasi(select) {
                if (select.dataset.initialized === 'true') {
                    return;
                }

                select.dataset.initialized = 'true';

                const input = select.querySelector('input[type="hidden"]');
                const toggle = select.querySelector('[data-search-select-toggle]');
                const label = select.querySelector('[data-search-select-label]');
                const popup = select.querySelector('[data-search-select-popup]');
                const search = select.querySelector('[data-search-select-search]');
                const error = select.querySelector('[data-search-select-error]');

                toggle?.addEventListener('click', function(event) {
                    event.stopPropagation();

                    if (popup.hasAttribute('hidden')) {
                        buka(select);
                    } else {
                        tutup(select);
                    }
                });

                select.querySelectorAll('[data-search-select-option]').forEach(function(option) {
                    option.addEventListener('click', function() {
                        const nilai = option.dataset.value ?? '';

                        input.value = nilai;
                        label.textContent = option.dataset.label ?? '';
                        label.classList.toggle('text-slate-400', nilai === '');
                        label.classList.toggle('text-slate-900', nilai !== '');
                        error?.setAttribute('hidden', '');
                        input.dispatchEvent(new Event('change', { bubbles: true }));

                        tutup(select);
                    });
                });

                search?.addEventListener('input', function() {
                    saring(select, search.value.trim().toLowerCase());
                });

                select.closest('form')?.addEventListener('submit', function(event) {
                    if (input.dataset.required !== 'true' || input.value.trim() !== '') {
                        return;
                    }

                    event.preventDefault();
                    error?.removeAttribute('hidden');
                    buka(select);
                });
            }

            function inisialisasiSemua() {
                semuaPilihan().forEach(inisialisasi);
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', inisialisasiSemua);
            } else {
                inisialisasiSemua();
            }

            document.addEventListener('click', function(event) {
                semuaPilihan().forEach(function(select) {
                    if (!select.contains(event.target)) {
                        tutup(select);
                    }
                });
            });

            document.addEventListener('keydown', function(event) {
                if (event.key === 'Escape') {
                    semuaPilihan().forEach(tutup);
                }
            });
        })();
    </script>
@endonce
