@props([
    'subtitle' => null,
])

@php
    $pengguna = auth()->user();
    $jam = (int) now()->format('H');
    $sapaan = match (true) {
        $jam < 11 => 'Selamat Pagi',
        $jam < 15 => 'Selamat Siang',
        $jam < 18 => 'Selamat Sore',
        default => 'Selamat Malam',
    };
    $peran = match ($pengguna?->role) {
        'admin' => 'Admin',
        'pembimbing' => 'Project Manager',
        'programmer' => 'Programmer',
        'siswa' => 'Tester',
        default => 'Pengguna',
    };
    $tanggal = now()->locale('id')->translatedFormat('l, j F Y');
@endphp

<div class="dw-card">
    <span class="dw-accent" aria-hidden="true"></span>

    <div class="dw-body">
        <div class="dw-left">
            <div class="dw-icon" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="1.8">
                    <circle cx="12" cy="12" r="4" />
                    <path stroke-linecap="round"
                        d="M12 2v2m0 16v2M4.9 4.9l1.4 1.4m11.4 11.4l1.4 1.4M2 12h2m16 0h2M4.9 19.1l1.4-1.4m11.4-11.4l1.4-1.4" />
                </svg>
            </div>

            <div class="dw-text">
                <p class="dw-eyebrow">{{ $sapaan }}</p>
                <p class="dw-name">{{ $pengguna?->name ?? 'Pengguna' }}</p>
                @if ($subtitle)
                    <p class="dw-sub">{{ $subtitle }}</p>
                @endif
            </div>
        </div>

        <div class="dw-meta">
            <span class="dw-role">{{ $peran }}</span>
            <span class="dw-date">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="1.8" aria-hidden="true">
                    <rect x="3" y="5" width="18" height="16" rx="2" />
                    <path stroke-linecap="round" d="M8 3v4m8-4v4M3 10h18" />
                </svg>
                {{ $tanggal }}
            </span>
        </div>
    </div>
</div>

@once
    <style>
        .dw-card {
            position: relative;
            overflow: hidden;
            margin-bottom: 20px;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            background: linear-gradient(100deg, #ffffff 0%, #ffffff 55%, #eff6ff 100%);
            box-shadow: 0 1px 2px rgba(15, 23, 42, .04);
        }

        .dw-accent {
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: linear-gradient(180deg, #2563eb, #6366f1);
        }

        .dw-body {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            padding: 16px 20px 16px 22px;
        }

        .dw-left {
            display: flex;
            align-items: center;
            gap: 14px;
            min-width: 0;
        }

        .dw-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            flex-shrink: 0;
            border-radius: 12px;
            border: 1px solid #dbeafe;
            background: #eff6ff;
            color: #2563eb;
        }

        .dw-icon svg {
            width: 22px;
            height: 22px;
        }

        .dw-text {
            min-width: 0;
        }

        .dw-eyebrow {
            margin: 0;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .06em;
            text-transform: uppercase;
            color: #2563eb;
        }

        .dw-name {
            margin: 2px 0 0;
            font-size: 18px;
            font-weight: 700;
            line-height: 1.25;
            color: #0f172a;
            overflow-wrap: anywhere;
        }

        .dw-sub {
            margin: 3px 0 0;
            font-size: 12px;
            line-height: 1.45;
            color: #64748b;
        }

        .dw-meta {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
        }

        .dw-role {
            display: inline-flex;
            align-items: center;
            padding: 4px 10px;
            border-radius: 999px;
            background: #eff6ff;
            color: #1d4ed8;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .dw-date {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border: 1px solid #e2e8f0;
            border-radius: 999px;
            background: #fff;
            color: #475569;
            font-size: 11px;
            font-weight: 500;
            white-space: nowrap;
        }

        .dw-date svg {
            width: 13px;
            height: 13px;
            color: #64748b;
        }

        @media (max-width: 640px) {
            .dw-body {
                padding: 14px 16px 14px 18px;
            }

            .dw-name {
                font-size: 16px;
            }
        }
    </style>
@endonce
