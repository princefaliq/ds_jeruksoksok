{{-- resources/views/partials/hero.blade.php --}}
<style>
    .hero-slide {
        position: absolute;
        inset: 0;
        opacity: 0;
        transition: opacity 0.8s ease-in-out;
        pointer-events: none;
    }

    .hero-slide.active {
        opacity: 1;
        pointer-events: auto;
    }

    .hero-slide img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .hero-dot {
        width: 0.625rem;
        height: 0.625rem;
        border-radius: 9999px;
        background: rgba(255, 255, 255, 0.5);
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
        padding: 0;
    }

    .hero-dot:hover {
        background: rgba(255, 255, 255, 0.75);
    }

    .hero-dot.active {
        background: #ffffff;
        width: 2rem;
    }
</style>

@php
    $slides = collect($heroSlides ?? []);

    $getSetting = function (string $key, $default = null) use ($settings) {
        $entry = $settings[$key] ?? null;
        if ($entry === null) return $default;

        if (is_array($entry)) {
            $val = $entry['value'] ?? $entry['default'] ?? null;
            return ($val === null || $val === '') ? $default : $val;
        }

        return ($entry === null || $entry === '') ? $default : $entry;
    };

    $getBool = function (string $key, bool $default = false) use ($getSetting) {
        $raw = $getSetting($key, null);
        if ($raw === null) return $default;
        return filter_var($raw, FILTER_VALIDATE_BOOLEAN);
    };

    $getInt = function (string $key, int $default = 0) use ($getSetting) {
        $raw = $getSetting($key, null);
        if ($raw === null || $raw === '') return $default;
        return (int) $raw;
    };

    $badgeText      = $getSetting('hero_badge_text', 'Portal Resmi Desa');
    $title          = $getSetting('hero_title', 'Transparansi & Pelayanan Publik');
    $subtitle       = $getSetting('hero_subtitle', '');
    $autoplay       = $getBool('hero_autoplay', true);
    $interval       = $getInt('hero_interval', 5000);
    $showArrows     = $getBool('hero_show_arrows', true);
    $showDots       = $getBool('hero_show_dots', true);
    $overlayOpacity = $getInt('hero_overlay_opacity', 85);
@endphp

<section
    class="relative w-full h-screen h-dvh min-h-[560px] overflow-hidden bg-dark-950 group"
    data-hero-slider
    data-autoplay="{{ $autoplay ? 'true' : 'false' }}"
    data-interval="{{ $interval }}"
>
    {{-- Slides --}}
    @forelse ($slides as $index => $slide)
        <div class="hero-slide {{ $index === 0 ? 'active' : '' }}">
            <img
                src="{{ $slide->image_url }}"
                alt="{{ $slide->image_alt ?? 'Hero slide' }}"
                @if ($index === 0)
                    fetchpriority="high"
                @else
                    loading="lazy"
                @endif
            >
            <div
                class="absolute inset-0"
                style="background: linear-gradient(to top, rgba(2, 6, 23, {{ $overlayOpacity / 100 }}), rgba(2, 6, 23, 0.3) 50%, rgba(2, 6, 23, 0.2));"
            ></div>
        </div>
    @empty
        <div class="hero-slide active">
            <img src="{{ asset('images/hero-placeholder.jpg') }}" alt="Default Hero">
            <div
                class="absolute inset-0"
                style="background: linear-gradient(to top, rgba(2, 6, 23, {{ $overlayOpacity / 100 }}), rgba(2, 6, 23, 0.3) 50%, rgba(2, 6, 23, 0.2));"
            ></div>
        </div>
    @endforelse

    {{-- Overlay Text --}}
    <div class="absolute inset-0 z-10 flex items-end">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full pb-20 sm:pb-24 lg:pb-28 text-white">
            @if ($badgeText)
                <span class="inline-block px-3 py-1 rounded-full bg-brand-600 text-xs font-bold uppercase tracking-wider mb-3 shadow-lg">
                    {{ $badgeText }}
                </span>
            @endif

            @if ($title)
                <h2 class="text-3xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight max-w-3xl leading-tight drop-shadow-lg">
                    {{ $title }}
                </h2>
            @endif

            @if ($subtitle)
                <p class="text-slate-200 text-sm sm:text-base max-w-xl mt-3 drop-shadow">
                    {{ $subtitle }}
                </p>
            @endif
        </div>
    </div>

    {{-- Navigation Arrows --}}
    @if ($showArrows && $slides->count() > 1)
        <button
            id="heroPrev"
            aria-label="Slide sebelumnya"
            class="absolute left-4 sm:left-6 top-1/2 -translate-y-1/2 z-30 w-12 h-12 rounded-full bg-white/15 hover:bg-white/30 backdrop-blur text-white flex items-center justify-center transition opacity-0 group-hover:opacity-100"
        >
            <i class="fa-solid fa-chevron-left"></i>
        </button>
        <button
            id="heroNext"
            aria-label="Slide berikutnya"
            class="absolute right-4 sm:right-6 top-1/2 -translate-y-1/2 z-30 w-12 h-12 rounded-full bg-white/15 hover:bg-white/30 backdrop-blur text-white flex items-center justify-center transition opacity-0 group-hover:opacity-100"
        >
            <i class="fa-solid fa-chevron-right"></i>
        </button>
    @endif

    {{-- Dots — ✅ naikkan dari bottom-12/16 ke bottom-20/24 --}}
    @if ($showDots && $slides->count() > 1)
        <div id="heroDots" class="absolute bottom-20 sm:bottom-24 left-1/2 -translate-x-1/2 z-30 flex gap-2"></div>
    @endif
</section>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const section = document.querySelector('[data-hero-slider]');
        if (!section) return;

        const slides = section.querySelectorAll('.hero-slide');
        if (slides.length === 0) return;

        const autoplay = section.dataset.autoplay === 'true';
        const interval = parseInt(section.dataset.interval, 10) || 5000;

        const prevBtn = section.querySelector('#heroPrev');
        const nextBtn = section.querySelector('#heroNext');
        const dotsContainer = section.querySelector('#heroDots');

        let current = 0;
        let timer = null;

        if (dotsContainer && dotsContainer.children.length === 0) {
            slides.forEach((_, i) => {
                const dot = document.createElement('button');
                dot.setAttribute('aria-label', `Slide ${i + 1}`);
                dot.className = 'hero-dot' + (i === 0 ? ' active' : '');
                dotsContainer.appendChild(dot);
            });
        }

        const dots = dotsContainer ? dotsContainer.querySelectorAll('.hero-dot') : [];

        const updateDots = () => {
            dots.forEach((dot, i) => {
                dot.className = 'hero-dot' + (i === current ? ' active' : '');
            });
        };

        const goTo = (index) => {
            slides[current].classList.remove('active');
            current = (index + slides.length) % slides.length;
            slides[current].classList.add('active');
            updateDots();
            restartAutoplay();
        };

        const next = () => goTo(current + 1);
        const prev = () => goTo(current - 1);

        const startAutoplay = () => {
            if (!autoplay || slides.length < 2) return;
            timer = setInterval(next, interval);
        };

        const stopAutoplay = () => {
            if (timer) { clearInterval(timer); timer = null; }
        };

        const restartAutoplay = () => { stopAutoplay(); startAutoplay(); };

        dots.forEach((dot, i) => {
            dot.addEventListener('click', () => goTo(i));
        });

        if (nextBtn) nextBtn.addEventListener('click', next);
        if (prevBtn) prevBtn.addEventListener('click', prev);

        section.addEventListener('mouseenter', stopAutoplay);
        section.addEventListener('mouseleave', startAutoplay);

        startAutoplay();
    });
</script>