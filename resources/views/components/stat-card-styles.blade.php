@once
    <style>
        /* =========================================================
           STAT CARD — gaya sama dengan dashboard Siswa & PM
           ========================================================= */

        @keyframes statCardIn {
            from {
                opacity: 0;
                transform: translateY(14px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .stat-card {
            opacity: 0;
            animation: statCardIn 0.55s cubic-bezier(0.2, 0.7, 0.2, 1) forwards;
            cursor: pointer;
            -webkit-tap-highlight-color: transparent;
            transition:
                transform 0.28s cubic-bezier(0.2, 0.7, 0.2, 1),
                box-shadow 0.28s ease,
                border-color 0.28s ease;
        }

        .stat-card:nth-child(1) {
            animation-delay: 0.05s;
        }

        .stat-card:nth-child(2) {
            animation-delay: 0.15s;
        }

        .stat-card:nth-child(3) {
            animation-delay: 0.25s;
        }

        .stat-card:nth-child(4) {
            animation-delay: 0.35s;
        }

        .stat-card:nth-child(5) {
            animation-delay: 0.45s;
        }

        @keyframes iconPulseVar {
            0%,
            100% {
                box-shadow: 0 0 0 0 rgba(var(--pulse-color), 0.35);
            }

            50% {
                box-shadow: 0 0 0 8px rgba(var(--pulse-color), 0);
            }
        }

        .stat-icon-pulse {
            animation: iconPulseVar 2.4s ease-out infinite;
            transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
            --pulse-color: 59, 130, 246;
        }

        .stat-card:hover {
            transform: translateY(-6px) scale(1.02);
            box-shadow: 0 16px 30px rgba(15, 23, 42, 0.12);
            border-color: rgba(var(--pulse-color, 59, 130, 246), 0.45);
        }

        .stat-card:active {
            transform: translateY(-2px) scale(0.98);
        }

        .stat-card:hover .stat-icon-pulse {
            transform: rotate(-8deg) scale(1.15);
        }

        .stat-card::after {
            content: "";
            position: absolute;
            top: 0;
            left: -60%;
            width: 40%;
            height: 100%;
            background: linear-gradient(
                115deg,
                transparent,
                rgba(255, 255, 255, 0.55),
                transparent
            );
            transform: skewX(-20deg);
            pointer-events: none;
            opacity: 0;
        }

        .stat-card:hover::after {
            opacity: 1;
            animation: statShine 0.85s ease forwards;
        }

        @keyframes statShine {
            from {
                left: -60%;
            }

            to {
                left: 130%;
            }
        }

        .stat-card-number {
            display: inline-block;
            transition: transform 0.28s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .stat-card:hover .stat-card-number {
            transform: scale(1.08);
        }

        .stat-card-ripple {
            position: absolute;
            border-radius: 50%;
            background: rgba(var(--pulse-color, 59, 130, 246), 0.3);
            transform: scale(0);
            animation: statRipple 0.6s ease-out forwards;
            pointer-events: none;
        }

        @keyframes statRipple {
            to {
                transform: scale(2.8);
                opacity: 0;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .stat-card {
                animation: none;
                opacity: 1;
            }

            .stat-icon-pulse {
                animation: none;
            }

            .stat-card:active,
            .stat-card:hover {
                transform: none;
                box-shadow: none;
            }

            .stat-card::after,
            .stat-card-ripple {
                display: none;
            }
        }
    </style>
@endonce
