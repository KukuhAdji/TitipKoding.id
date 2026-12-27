@props(['tagline', 'subtitle', 'instagramDmUrl'])

@php
    $parts = array_map('trim', explode(',', $tagline, 2));
    $lineOne = isset($parts[1]) ? $parts[0].',' : $tagline;
    $lineTwo = $parts[1] ?? '';
@endphp

<section
    id="hero"
    aria-labelledby="hero-heading"
    class="relative flex min-h-[calc(100svh-72px)] flex-col justify-between overflow-x-clip px-5 pb-10 pt-10 sm:min-h-[calc(100svh-80px)] sm:px-8 sm:pb-12 sm:pt-14"
>
    <div class="mx-auto my-auto flex w-full max-w-[1152px] flex-col items-center text-center">
        <div class="relative flex w-full items-center justify-center py-4 sm:py-10">
            <div
                data-hero-brackets
                aria-hidden="true"
                class="pointer-events-none absolute inset-x-0 top-1/2 hidden -translate-y-1/2 items-center justify-between sm:flex"
            >
                <svg
                    data-hero-bracket="left"
                    width="96"
                    height="196"
                    viewBox="0 0 194 388"
                    fill="none"
                    class="h-28 w-auto md:h-40 lg:h-56"
                >
                    <path d="M194 12L12 194L194 376V294L94 194L194 94V12Z" fill="#245FE6"/>
                </svg>

                <svg
                    data-hero-bracket="right"
                    width="96"
                    height="196"
                    viewBox="454 0 194 388"
                    fill="none"
                    class="h-28 w-auto md:h-40 lg:h-56"
                >
                    <path d="M454 12L636 194L454 376V294L554 194L454 94V12Z" fill="#245FE6"/>
                </svg>
            </div>

            <div class="relative z-10 flex max-w-[780px] flex-col items-center px-2 sm:px-16">
                <div aria-hidden="true" class="mb-5 flex items-center gap-3 sm:hidden">
                    <svg width="16" height="28" viewBox="0 0 194 388" fill="none">
                        <path d="M194 12L12 194L194 376V294L94 194L194 94V12Z" fill="#245FE6"/>
                    </svg>
                    <svg data-hero-caret width="34" height="22" viewBox="174 50 300 193" fill="none">
                        <path d="M324 50L474 200L431 243L324 136L217 243L174 200L324 50Z" fill="#0AB1D1"/>
                    </svg>
                    <svg width="16" height="28" viewBox="454 0 194 388" fill="none">
                        <path d="M454 12L636 194L454 376V294L554 194L454 94V12Z" fill="#245FE6"/>
                    </svg>
                </div>

                <div data-hero-caret aria-hidden="true" class="mb-6 hidden sm:block">
                    <svg width="56" height="36" viewBox="174 50 300 193" fill="none">
                        <path d="M324 50L474 200L431 243L324 136L217 243L174 200L324 50Z" fill="#0AB1D1"/>
                    </svg>
                </div>

                <h1
                    id="hero-heading"
                    class="text-[clamp(2.5rem,7vw,5.25rem)] font-extrabold leading-[1.05] tracking-[-0.025em] text-star"
                >
                    <span class="block overflow-hidden pb-1">
                        <span data-hero-line class="block">{{ $lineOne }}</span>
                    </span>
                    @if ($lineTwo !== '')
                        <span class="block overflow-hidden pb-1">
                            <span data-hero-line class="block">{{ $lineTwo }}</span>
                        </span>
                    @endif
                </h1>

                <p
                    data-hero-sub
                    class="mt-6 max-w-[46ch] text-base leading-[1.65] text-mist sm:mt-7 sm:text-lg"
                >
                    {{ $subtitle }}
                </p>

                <div data-hero-sub class="mt-9 flex flex-wrap items-center justify-center gap-3.5 sm:gap-4">
                    <a
                        href="{{ $instagramDmUrl }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        data-magnetic
                        data-track-event="klik_pesan"
                        data-track-position="hero"
                        class="inline-flex h-12 items-center justify-center rounded-full bg-koding px-7 text-base font-semibold text-white transition-colors hover:bg-koding-hover active:scale-[0.98]"
                    >
                        Pesan sekarang
                    </a>

                    <a
                        href="#portofolio"
                        class="inline-flex h-12 items-center justify-center rounded-full border border-line-control bg-transparent px-7 text-base font-semibold text-star transition-colors hover:border-cyan hover:text-cyan active:scale-[0.98]"
                    >
                        Lihat portofolio
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div data-hero-sub class="mx-auto mt-6 flex justify-center">
        <a
            href="#kenapa"
            class="inline-flex min-h-[44px] items-center gap-2 rounded-full px-4 text-sm font-medium text-mist transition-colors hover:text-cyan"
        >
            <svg width="14" height="9" viewBox="0 0 14 9" fill="none" aria-hidden="true" class="rotate-180">
                <path d="M7 0L14 7.2L12.1 9L7 3.8L1.9 9L0 7.2L7 0Z" fill="#0AB1D1"/>
            </svg>
            <span>gulir ke bawah</span>
        </a>
    </div>
</section>
