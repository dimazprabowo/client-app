{{--
    Auth Platform Illustration - Futuristic enterprise platform visual.

    Template (boilerplate) context: enterprise application platform with
    authentication, role-based access control, and user management.
    Visual language: glowing core (security), orbiting nodes (connected
    services), glassmorphism side cards (users & permissions), live
    telemetry chips, and ambient particles over the blue gradient panel.

    Semua animasi memakai kelas auth-anim-* (lihat app.css) — mati total
    pada prefers-reduced-motion. Gradient cyan->indigo dipakai untuk aksen
    agar tetap terbaca di atas panel biru (light & dark mode sama-sama aman).
--}}
<svg class="w-full h-auto max-w-md mx-auto" viewBox="0 0 480 320" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" aria-hidden="true">
    <defs>
        {{-- Accent gradient: cyan -> indigo (reads well on blue panel, both modes) --}}
        <linearGradient id="ap-accent" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0" stop-color="#7dd3fc"/>
            <stop offset="1" stop-color="#818cf8"/>
        </linearGradient>
        {{-- Soft halo behind core --}}
        <radialGradient id="ap-halo" cx="0.5" cy="0.5" r="0.5">
            <stop offset="0" stop-color="#7dd3fc" stop-opacity="0.32"/>
            <stop offset="1" stop-color="#7dd3fc" stop-opacity="0"/>
        </radialGradient>
        {{-- Glass card face --}}
        <linearGradient id="ap-glass" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" stop-color="currentColor" stop-opacity="0.14"/>
            <stop offset="1" stop-color="currentColor" stop-opacity="0.04"/>
        </linearGradient>
        {{-- Downlight beam (vertikal, memudar ke bawah) — warm amber --}}
        <linearGradient id="ap-beam" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" stop-color="#fde68a" stop-opacity="0.24"/>
            <stop offset="0.6" stop-color="#fcd34d" stop-opacity="0.07"/>
            <stop offset="1" stop-color="#fbbf24" stop-opacity="0"/>
        </linearGradient>
        {{-- Soft glow for the core frame --}}
        <filter id="ap-glow" x="-40%" y="-40%" width="180%" height="180%">
            <feGaussianBlur stdDeviation="3.5" result="blur"/>
            <feMerge>
                <feMergeNode in="blur"/>
                <feMergeNode in="SourceGraphic"/>
            </feMerge>
        </filter>
    </defs>

    {{-- Ambient halo --}}
    <circle cx="240" cy="158" r="95" fill="url(#ap-halo)" stroke="none" class="auth-anim-glow"/>

    {{-- Fixture lampu (housing — selalu terlihat walau lampu off, statis) --}}
    <ellipse cx="240" cy="5" rx="26" ry="5" fill="#fde68a" stroke="none" opacity="0.35"/>

    {{-- Output cahaya (titik pijar + beam + pool) — satu sistem utuh:
         outer g = saklar lampOn (Alpine x-show, fade 400ms saat toggle),
         inner g = ignition flicker sekali jalan saat load lalu hold 1,
         tiap elemen = shimmer opacity-only delay sama agar denyut menyatu. --}}
    <g x-show="lampOn" x-transition.opacity.duration.400ms>
        <g class="auth-anim-lamp-ignition">
            <ellipse cx="240" cy="292" rx="150" ry="11" fill="#fbbf24" opacity="0.1" stroke="none" class="auth-anim-shimmer" style="animation-delay: -1.5s"/>
            <circle cx="240" cy="4" r="4" fill="#fef3c7" stroke="none" opacity="0.9" filter="url(#ap-glow)" class="auth-anim-shimmer" style="animation-delay: -1.5s"/>
            <path d="M 214 9 L 266 9 L 390 292 L 90 292 Z" fill="url(#ap-beam)" stroke="none" class="auth-anim-shimmer" style="animation-delay: -1.5s"/>
        </g>
    </g>

    {{-- Orbit ring 1 (fast, clockwise) — bbox = ring circle, jadi node di dalamnya ikut mengorbit --}}
    <g class="auth-anim-orbit" style="--orbit-duration: 14s">
        <circle cx="240" cy="158" r="62" stroke-width="0.8" opacity="0.35" stroke-dasharray="2 6"/>
        <circle cx="240" cy="96" r="4" fill="url(#ap-accent)" stroke="none"/>
    </g>

    {{-- Orbit ring 2 (slow, counter-clockwise) --}}
    <g class="auth-anim-orbit" style="--orbit-duration: 26s; animation-direction: reverse">
        <circle cx="240" cy="158" r="92" stroke-width="0.7" opacity="0.22" stroke-dasharray="1 7"/>
        <circle cx="240" cy="66" r="3" fill="#7dd3fc" stroke="none" opacity="0.9"/>
        <circle cx="240" cy="250" r="2.5" fill="currentColor" stroke="none" opacity="0.45"/>
    </g>

    {{-- Pulse rings behind core (decorative) --}}
    <circle cx="240" cy="158" r="44" stroke-width="1" opacity="0" class="auth-anim-pulse"/>
    <circle cx="240" cy="158" r="44" stroke-width="1" opacity="0" class="auth-anim-pulse" style="animation-delay: 1.3s"/>

    {{-- Core: glowing glass tile + security shield --}}
    <g transform="translate(240, 158)">
        <g class="auth-anim-float-soft">
            <rect x="-32" y="-32" width="64" height="64" rx="16"
                  fill="url(#ap-glass)" stroke="url(#ap-accent)" stroke-width="1.5" filter="url(#ap-glow)"/>
            {{-- Shield outline --}}
            <path d="M 0 -17 L 11 -12 L 11 0 Q 11 12 0 17 Q -11 12 -11 0 L -11 -12 Z"
                  stroke="url(#ap-accent)" stroke-width="2" fill="#0f172a" fill-opacity="0.25"/>
            {{-- Checkmark --}}
            <path d="M -5 0 L -1.5 3.5 L 6 -4" stroke="#7dd3fc" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
        </g>
    </g>

    {{-- Connection streams: cards <-> core (animated data flow) --}}
    <path d="M 182 158 Q 194 158 206 158" stroke-width="1" opacity="0.45" stroke-dasharray="3 4" class="auth-anim-dash"/>
    <path d="M 298 158 Q 286 158 274 158" stroke-width="1" opacity="0.45" stroke-dasharray="3 4" class="auth-anim-dash" style="animation-delay: 1.4s"/>

    {{-- Left glass card: User Management — outer g positions, inner g floats --}}
    <g transform="translate(64, 100)">
        <g class="auth-anim-float-soft" style="animation-delay: 0.6s">
            <rect x="0" y="0" width="116" height="118" rx="12" fill="url(#ap-glass)" stroke-width="1" opacity="0.9" stroke-opacity="0.35"/>
            {{-- Header --}}
            <circle cx="14" cy="14" r="4" stroke="url(#ap-accent)" stroke-width="1.5" fill="none"/>
            <rect x="24" y="10" width="58" height="8" rx="2" stroke-width="1" opacity="0.45"/>
            {{-- User rows --}}
            <g transform="translate(12, 32)">
                <circle cx="8" cy="8" r="7" stroke-width="1.5" opacity="0.75"/>
                <path d="M 3 15 Q 8 11 13 15" stroke-width="1.5" opacity="0.75"/>
                <rect x="22" y="3" width="56" height="4.5" rx="1" stroke-width="1" opacity="0.45"/>
                <rect x="22" y="11" width="38" height="3.5" rx="1" stroke-width="1" opacity="0.3"/>
                <circle cx="94" cy="8" r="3" fill="#34d399" stroke="none" opacity="0.9"/>
            </g>
            <g transform="translate(12, 60)">
                <circle cx="8" cy="8" r="7" stroke-width="1.5" opacity="0.75"/>
                <path d="M 3 15 Q 8 11 13 15" stroke-width="1.5" opacity="0.75"/>
                <rect x="22" y="3" width="50" height="4.5" rx="1" stroke-width="1" opacity="0.45"/>
                <rect x="22" y="11" width="34" height="3.5" rx="1" stroke-width="1" opacity="0.3"/>
                <circle cx="94" cy="8" r="3" fill="#34d399" stroke="none" opacity="0.9"/>
            </g>
            <g transform="translate(12, 88)">
                <circle cx="8" cy="8" r="7" stroke-width="1.5" opacity="0.75"/>
                <path d="M 3 15 Q 8 11 13 15" stroke-width="1.5" opacity="0.75"/>
                <rect x="22" y="3" width="44" height="4.5" rx="1" stroke-width="1" opacity="0.45"/>
                <rect x="22" y="11" width="30" height="3.5" rx="1" stroke-width="1" opacity="0.3"/>
                <circle cx="94" cy="8" r="3" stroke-width="1.5" opacity="0.45"/>
            </g>
        </g>
    </g>

    {{-- Right glass card: Role / Permission matrix — outer g positions, inner g floats --}}
    <g transform="translate(300, 100)">
        <g class="auth-anim-float-soft" style="animation-delay: 1.2s">
            <rect x="0" y="0" width="116" height="118" rx="12" fill="url(#ap-glass)" stroke-width="1" opacity="0.9" stroke-opacity="0.35"/>
            {{-- Header gear --}}
            <circle cx="14" cy="14" r="4.5" stroke="url(#ap-accent)" stroke-width="1.5" fill="none"/>
            <path d="M 14 6.5 L 14 9 M 14 19 L 14 21.5 M 6.5 14 L 9 14 M 19 14 L 21.5 14" stroke="url(#ap-accent)" stroke-width="1.5"/>
            <rect x="24" y="10" width="58" height="8" rx="2" stroke-width="1" opacity="0.45"/>
            {{-- Permission rows --}}
            <g transform="translate(12, 32)">
                <rect x="0" y="2" width="42" height="6" rx="2" stroke-width="1" opacity="0.45"/>
                <rect x="56" y="0" width="11" height="11" rx="3" stroke="#7dd3fc" stroke-width="1.5" opacity="0.9"/>
                <path d="M 59 5.5 L 61.5 8 L 65 3.5" stroke="#7dd3fc" stroke-width="1.5" opacity="0.95"/>
                <rect x="74" y="0" width="11" height="11" rx="3" stroke="#7dd3fc" stroke-width="1.5" opacity="0.9"/>
                <path d="M 77 5.5 L 79.5 8 L 83 3.5" stroke="#7dd3fc" stroke-width="1.5" opacity="0.95"/>
                <rect x="92" y="0" width="11" height="11" rx="3" stroke-width="1.5" opacity="0.4"/>
            </g>
            <g transform="translate(12, 60)">
                <rect x="0" y="2" width="36" height="6" rx="2" stroke-width="1" opacity="0.45"/>
                <rect x="56" y="0" width="11" height="11" rx="3" stroke="#7dd3fc" stroke-width="1.5" opacity="0.9"/>
                <path d="M 59 5.5 L 61.5 8 L 65 3.5" stroke="#7dd3fc" stroke-width="1.5" opacity="0.95"/>
                <rect x="74" y="0" width="11" height="11" rx="3" stroke-width="1.5" opacity="0.4"/>
                <rect x="92" y="0" width="11" height="11" rx="3" stroke-width="1.5" opacity="0.4"/>
            </g>
            <g transform="translate(12, 88)">
                <rect x="0" y="2" width="46" height="6" rx="2" stroke-width="1" opacity="0.45"/>
                <rect x="56" y="0" width="11" height="11" rx="3" stroke="#7dd3fc" stroke-width="1.5" opacity="0.9"/>
                <path d="M 59 5.5 L 61.5 8 L 65 3.5" stroke="#7dd3fc" stroke-width="1.5" opacity="0.95"/>
                <rect x="74" y="0" width="11" height="11" rx="3" stroke="#7dd3fc" stroke-width="1.5" opacity="0.9"/>
                <path d="M 77 5.5 L 79.5 8 L 83 3.5" stroke="#7dd3fc" stroke-width="1.5" opacity="0.95"/>
                <rect x="92" y="0" width="11" height="11" rx="3" stroke="#7dd3fc" stroke-width="1.5" opacity="0.9"/>
                <path d="M 95 5.5 L 97.5 8 L 101 3.5" stroke="#7dd3fc" stroke-width="1.5" opacity="0.95"/>
            </g>
        </g>
    </g>

    {{-- Bottom-left telemetry chip: live status --}}
    <g transform="translate(70, 240)">
        <g class="auth-anim-float-soft" style="animation-delay: 1.8s">
            <rect x="0" y="0" width="96" height="42" rx="10" fill="url(#ap-glass)" stroke-width="1" opacity="0.9" stroke-opacity="0.3"/>
            <circle cx="16" cy="21" r="4" fill="#34d399" stroke="none" opacity="0.95"/>
            <circle cx="16" cy="21" r="4" fill="none" stroke="#34d399" stroke-width="1" opacity="0.5" class="auth-anim-pulse"/>
            <rect x="28" y="12" width="46" height="5" rx="1.5" stroke-width="1" opacity="0.45"/>
            <rect x="28" y="23" width="32" height="4" rx="1.5" stroke-width="1" opacity="0.3"/>
        </g>
    </g>

    {{-- Bottom-right telemetry chip: animated chart bars --}}
    <g transform="translate(314, 236)">
        <g class="auth-anim-float-soft" style="animation-delay: 2.4s">
            <rect x="0" y="0" width="96" height="54" rx="10" fill="url(#ap-glass)" stroke-width="1" opacity="0.9" stroke-opacity="0.3"/>
            {{-- Equalizer bars (pumping from baseline y=40) --}}
            <rect x="14" y="18" width="8" height="22" rx="2" fill="url(#ap-accent)" stroke="none" opacity="0.85" class="auth-anim-bar"/>
            <rect x="28" y="12" width="8" height="28" rx="2" fill="url(#ap-accent)" stroke="none" opacity="0.85" class="auth-anim-bar" style="animation-delay: 0.4s"/>
            <rect x="42" y="22" width="8" height="18" rx="2" fill="url(#ap-accent)" stroke="none" opacity="0.85" class="auth-anim-bar" style="animation-delay: 0.8s"/>
            <rect x="56" y="15" width="8" height="25" rx="2" fill="url(#ap-accent)" stroke="none" opacity="0.85" class="auth-anim-bar" style="animation-delay: 1.2s"/>
            {{-- Sparkline --}}
            <path d="M 14 10 L 26 6 L 38 11 L 50 5 L 64 9" stroke="#7dd3fc" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" opacity="0.8" fill="none"/>
        </g>
    </g>

    {{-- Floating ambient particles + tech markers (elemen tanpa atribut transform -> aman untuk float) --}}
    <circle cx="110" cy="66" r="2.5" fill="currentColor" stroke="none" opacity="0.35" class="auth-anim-float-soft" style="animation-delay: 0.9s"/>
    <circle cx="370" cy="72" r="2" fill="#7dd3fc" stroke="none" opacity="0.5" class="auth-anim-float-soft" style="animation-delay: 1.7s"/>
    <circle cx="240" cy="40" r="2" fill="currentColor" stroke="none" opacity="0.3" class="auth-anim-float-soft" style="animation-delay: 2.3s"/>
    <circle cx="430" cy="200" r="2.5" fill="currentColor" stroke="none" opacity="0.3" class="auth-anim-float-soft" style="animation-delay: 0.3s"/>
    <circle cx="46" cy="190" r="2" fill="#7dd3fc" stroke="none" opacity="0.45" class="auth-anim-float-soft" style="animation-delay: 2.9s"/>
    <path d="M 60 44 h10 M 65 39 v10" stroke-width="1.5" opacity="0.4"/>
    <path d="M 410 250 h10 M 415 245 v10" stroke-width="1.5" opacity="0.4"/>
</svg>
