@props(['tagline', 'instagramHandle', 'instagramProfileUrl'])

<footer data-reveal-footer class="border-t border-line py-10 sm:py-12">
    <div class="mx-auto flex max-w-[1152px] flex-col gap-6 px-5 sm:px-8 md:flex-row md:items-center md:justify-between">
        <div class="flex flex-col gap-2">
            <a href="#hero" class="inline-flex min-h-[44px] w-fit items-center gap-2.5 text-star hover:opacity-90">
                <svg width="32" height="19" viewBox="0 0 648 388" fill="none" aria-hidden="true">
                    <path d="M194 12L12 194L194 376V294L94 194L194 94V12Z" fill="#245FE6"/>
                    <path d="M324 50L474 200L431 243L324 136L217 243L174 200L324 50Z" fill="#0AB1D1"/>
                    <path d="M454 12L636 194L454 376V294L554 194L454 94V12Z" fill="#245FE6"/>
                </svg>
                <span class="text-base font-extrabold tracking-[-0.02em] text-star">
                    TitipKoding<span class="text-cyan">.id</span>
                </span>
            </a>
            <p class="text-sm text-mist">
                {{ $tagline }}
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3 sm:gap-5">
            <a
                href="{{ $instagramProfileUrl }}"
                target="_blank"
                rel="noopener noreferrer"
                class="inline-flex min-h-[44px] items-center text-sm font-semibold text-koding-soft transition-colors hover:text-cyan"
            >
                Instagram {{ $instagramHandle }}
            </a>

            {{-- Motion pause control for ambient starfield running > 5s (WCAG 2.2.2 / R-39) --}}
            <button
                type="button"
                x-data="starfieldToggle"
                @click="toggle"
                x-bind:aria-pressed="pressedAttr"
                x-bind:disabled="systemReduced"
                x-text="labelText"
                class="inline-flex min-h-[44px] items-center rounded-full border border-line-control px-4 text-xs font-semibold text-mist transition-colors hover:border-cyan hover:text-star"
            >
                Jeda animasi bintang
            </button>

            <p class="text-sm text-mist">
                &copy; {{ date('Y') }} TitipKoding.id
            </p>
        </div>
    </div>
</footer>
